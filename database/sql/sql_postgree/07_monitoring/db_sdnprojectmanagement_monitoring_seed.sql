-- =============================================================================
-- PostgreSQL (pgsql) Seed: App Monitoring (Domains, Servers, Databases, Traffic Endpoints & RBAC)
-- =============================================================================

-- 1. Seed 5 Domain Awal
DO $$
DECLARE
    v_now TIMESTAMP(0) := CURRENT_TIMESTAMP;
BEGIN
    INSERT INTO public.monitoring_domains (
        slug, fqdn, app_label, environment, gateway_type, waf_enabled, tls_version,
        ssl_issuer, ssl_expires_at, ssl_status, latency_ms, requests_per_day,
        node_status, last_ping_at, is_active, created_at, updated_at
    )
    SELECT src.slug, src.fqdn, src.app_label, src.environment, src.gateway_type, src.waf_enabled,
           src.tls_version, src.ssl_issuer, src.ssl_expires_at, src.ssl_status, src.latency_ms,
           src.requests_per_day, src.node_status, v_now, TRUE, v_now, v_now
    FROM (VALUES
        ('api-core',       'api-core.enterprise.internal',   'Middleware Project', 'Production', 'Nginx Ingress + Kong',   TRUE, 'TLS 1.3', 'SDN Internal CA',   (CURRENT_DATE + 120), 'valid', 18, 920000, 'online'),
        ('company-org',    'company.org',                    'Company Website',    'Production', 'Cloudflare WAF + Nginx', TRUE, 'TLS 1.3', 'Let''s Encrypt R3', (CURRENT_DATE + 75),  'valid', 26, 610000, 'online'),
        ('promo-campaign', 'promo.campaign.io',              'Landing Campaign',   'Production', 'Cloudflare Edge',        TRUE, 'TLS 1.3', 'Let''s Encrypt R3', (CURRENT_DATE + 60),  'valid', 31, 340000, 'online'),
        ('api-mobile',     'api-mobile.enterprise.internal', 'Mobile CRM App',     'Production', 'Kong API Gateway',       TRUE, 'TLS 1.3', 'SDN Internal CA',   (CURRENT_DATE + 95),  'valid', 22, 410000, 'online'),
        ('telemetry-hub',  'telemetry-hub.internal',         'Analytics Tool',     'Production', 'Traefik Ingress',        TRUE, 'TLS 1.3', 'SDN Internal CA',   (CURRENT_DATE + 140), 'valid', 15, 160000, 'online')
    ) AS src(slug, fqdn, app_label, environment, gateway_type, waf_enabled, tls_version, ssl_issuer, ssl_expires_at, ssl_status, latency_ms, requests_per_day, node_status)
    WHERE NOT EXISTS (
        SELECT 1 FROM public.monitoring_domains target
        WHERE target.slug = src.slug AND target.deleted_at IS NULL
    );
END $$;

-- 1b. Sinkronisasi Snapshot Domain dari public.workspace_projects (tanpa FK)
DO $$
DECLARE
    v_now_sync TIMESTAMP(0) := CURRENT_TIMESTAMP;
BEGIN
    IF to_regclass('public.workspace_projects') IS NOT NULL THEN
        INSERT INTO public.monitoring_domains (
            source_project_code, source_project_title, slug, fqdn, app_label,
            environment, gateway_type, waf_enabled, tls_version, ssl_issuer,
            ssl_expires_at, ssl_status, latency_ms, requests_per_day, node_status,
            last_ping_at, synced_at, is_active, created_at, updated_at
        )
        SELECT
            wp.code,
            wp.title,
            LOWER(REPLACE(REPLACE(REPLACE(TRIM(wp.domain), 'https://', ''), 'http://', ''), '.', '-')),
            LOWER(REPLACE(REPLACE(TRIM(wp.domain), 'https://', ''), 'http://', '')),
            COALESCE(NULLIF(TRIM(wp.category), ''), wp.title),
            'Production',
            'Nginx Ingress',
            TRUE,
            'TLS 1.3',
            'SDN Internal CA',
            (CURRENT_DATE + 90),
            'valid',
            24,
            0,
            'online',
            v_now_sync,
            v_now_sync,
            TRUE,
            v_now_sync,
            v_now_sync
        FROM public.workspace_projects wp
        WHERE wp.domain IS NOT NULL
          AND TRIM(wp.domain) <> ''
          AND wp.deleted_at IS NULL
          AND NOT EXISTS (
              SELECT 1 FROM public.monitoring_domains md
              WHERE md.fqdn = LOWER(REPLACE(REPLACE(TRIM(wp.domain), 'https://', ''), 'http://', ''))
                AND md.deleted_at IS NULL
          );
    END IF;
END $$;

-- 2. Seed Servers
DO $$
DECLARE
    v_now TIMESTAMP(0) := CURRENT_TIMESTAMP;
    v_dom_api BIGINT;
    v_dom_co  BIGINT;
    v_dom_pr  BIGINT;
    v_dom_mob BIGINT;
    v_dom_tel BIGINT;
BEGIN
    SELECT id INTO v_dom_api FROM public.monitoring_domains WHERE slug = 'api-core' AND deleted_at IS NULL LIMIT 1;
    SELECT id INTO v_dom_co  FROM public.monitoring_domains WHERE slug = 'company-org' AND deleted_at IS NULL LIMIT 1;
    SELECT id INTO v_dom_pr  FROM public.monitoring_domains WHERE slug = 'promo-campaign' AND deleted_at IS NULL LIMIT 1;
    SELECT id INTO v_dom_mob FROM public.monitoring_domains WHERE slug = 'api-mobile' AND deleted_at IS NULL LIMIT 1;
    SELECT id INTO v_dom_tel FROM public.monitoring_domains WHERE slug = 'telemetry-hub' AND deleted_at IS NULL LIMIT 1;

    IF NOT EXISTS (SELECT 1 FROM public.monitoring_servers) THEN
        INSERT INTO public.monitoring_servers (domain_id, node_name, host_ip, region, os_stack, vcpu, ram_gb, storage_tb, cpu_usage_pct, ram_usage_pct, status, is_active, created_at, updated_at)
        VALUES
            (v_dom_api, 'node-middleware-01', '10.16.8.21', 'JKT-DC1', 'Ubuntu 24.04 / PHP 8.3', 8, 32, 0.80, 38.50, 54.00, 'online', TRUE, v_now, v_now),
            (v_dom_co,  'node-web-corp-01',   '10.16.8.22', 'JKT-DC1', 'Ubuntu 24.04 / Nginx',   8, 32, 0.60, 29.00, 46.00, 'online', TRUE, v_now, v_now),
            (v_dom_pr,  'node-landing-01',    '10.16.8.23', 'SG-EDGE', 'Alpine / Node 20',       4, 16, 0.40, 22.00, 35.00, 'online', TRUE, v_now, v_now),
            (v_dom_mob, 'node-mobile-api-01', '10.16.8.24', 'JKT-DC1', 'Ubuntu 24.04 / PHP 8.3', 8, 32, 0.70, 44.20, 61.50, 'online', TRUE, v_now, v_now),
            (v_dom_tel, 'node-telemetry-01',  '10.16.8.25', 'JKT-DC2', 'Debian 12 / Go 1.22',    8, 32, 0.70, 31.80, 49.00, 'online', TRUE, v_now, v_now);
    END IF;

    IF NOT EXISTS (SELECT 1 FROM public.monitoring_databases) THEN
        INSERT INTO public.monitoring_databases (domain_id, schema_name, table_name, engine, row_count, data_size_mb, index_size_mb, iops, status, is_active, created_at, updated_at)
        VALUES
            (v_dom_api, 'public', 'tbl_middleware_logs',    'PostgreSQL', 1840000, 1420.50, 310.20, 420, 'healthy', TRUE, v_now, v_now),
            (v_dom_co,  'public', 'tbl_company_articles',   'PostgreSQL',   42500,  310.00,  48.50, 180, 'healthy', TRUE, v_now, v_now),
            (v_dom_pr,  'public', 'tbl_landing_leads',      'PostgreSQL',  128900,  240.80,  36.00, 210, 'healthy', TRUE, v_now, v_now),
            (v_dom_mob, 'public', 'tbl_mobile_sync_tokens', 'PostgreSQL',  650400,  580.40, 125.00, 320, 'healthy', TRUE, v_now, v_now),
            (v_dom_tel, 'public', 'tbl_telemetry_events',   'PostgreSQL', 3210000, 1650.00, 412.00, 290, 'healthy', TRUE, v_now, v_now);
    END IF;

    IF NOT EXISTS (SELECT 1 FROM public.monitoring_traffic_endpoints) THEN
        INSERT INTO public.monitoring_traffic_endpoints (domain_id, method, endpoint_path, requests_24h, avg_latency_ms, status_2xx_pct, status_4xx_pct, status_5xx_pct, bandwidth_gb_24h, is_active, created_at, updated_at)
        VALUES
            (v_dom_api, 'POST', '/api/v1/erp/sync-orders', 482000, 24, 99.85, 0.13, 0.02, 18.40, TRUE, v_now, v_now),
            (v_dom_co,  'GET',  '/articles/latest',         310000, 19, 99.90, 0.09, 0.01,  9.20, TRUE, v_now, v_now),
            (v_dom_pr,  'POST', '/leads/submit',            195000, 28, 99.70, 0.27, 0.03,  4.80, TRUE, v_now, v_now),
            (v_dom_mob, 'GET',  '/api/v2/crm/customers',    275000, 21, 99.82, 0.16, 0.02, 10.60, TRUE, v_now, v_now),
            (v_dom_tel, 'POST', '/ingest/events/batch',     148000, 14, 99.88, 0.10, 0.02,  5.20, TRUE, v_now, v_now);
    END IF;
END $$;

-- 5. Seed RBAC Permissions Mutasi untuk App Monitoring
DO $$
DECLARE
    v_mon_app_id  BIGINT;
    v_mod_dash    BIGINT;
    v_mod_srv     BIGINT;
    v_mod_trf     BIGINT;
    v_mod_db      BIGINT;
    v_mod_dom     BIGINT;
    v_super_admin BIGINT;
BEGIN
    SELECT id INTO v_mon_app_id FROM public.app WHERE slug = 'monitoring' LIMIT 1;

    IF v_mon_app_id IS NOT NULL THEN
        SELECT id INTO v_mod_dash FROM public.module WHERE app_id = v_mon_app_id AND slug = 'dashboard' LIMIT 1;
        SELECT id INTO v_mod_srv  FROM public.module WHERE app_id = v_mon_app_id AND slug = 'servers' LIMIT 1;
        SELECT id INTO v_mod_trf  FROM public.module WHERE app_id = v_mon_app_id AND slug = 'traffic' LIMIT 1;
        SELECT id INTO v_mod_db   FROM public.module WHERE app_id = v_mon_app_id AND slug = 'database' LIMIT 1;
        SELECT id INTO v_mod_dom  FROM public.module WHERE app_id = v_mon_app_id AND slug = 'domains' LIMIT 1;

        INSERT INTO public.permissions (name, guard_name, module_id, created_at, updated_at)
        SELECT src.name, 'web', src.module_id, CURRENT_TIMESTAMP, CURRENT_TIMESTAMP
        FROM (VALUES
            (v_mod_dash, 'monitoring.dashboard.view'),
            (v_mod_srv,  'monitoring.servers.view'),
            (v_mod_srv,  'monitoring.servers.create'),
            (v_mod_srv,  'monitoring.servers.update'),
            (v_mod_srv,  'monitoring.servers.delete'),
            (v_mod_srv,  'monitoring.servers.restore'),
            (v_mod_trf,  'monitoring.traffic.view'),
            (v_mod_trf,  'monitoring.traffic.create'),
            (v_mod_trf,  'monitoring.traffic.update'),
            (v_mod_trf,  'monitoring.traffic.delete'),
            (v_mod_trf,  'monitoring.traffic.restore'),
            (v_mod_db,   'monitoring.database.view'),
            (v_mod_db,   'monitoring.database.create'),
            (v_mod_db,   'monitoring.database.update'),
            (v_mod_db,   'monitoring.database.delete'),
            (v_mod_db,   'monitoring.database.restore'),
            (v_mod_dom,  'monitoring.domains.view'),
            (v_mod_dom,  'monitoring.domains.create'),
            (v_mod_dom,  'monitoring.domains.update'),
            (v_mod_dom,  'monitoring.domains.delete'),
            (v_mod_dom,  'monitoring.domains.restore')
        ) AS src(module_id, name)
        WHERE src.module_id IS NOT NULL
          AND NOT EXISTS (
              SELECT 1 FROM public.permissions t WHERE t.name = src.name
          );

        SELECT id INTO v_super_admin FROM public.roles WHERE LOWER(name) = 'super admin' LIMIT 1;
        IF v_super_admin IS NOT NULL THEN
            INSERT INTO public.role_has_permissions (permission_id, role_id)
            SELECT p.id, v_super_admin
            FROM public.permissions p
            WHERE p.name LIKE 'monitoring.%'
              AND NOT EXISTS (
                  SELECT 1 FROM public.role_has_permissions rhp
                  WHERE rhp.permission_id = p.id AND rhp.role_id = v_super_admin
              );
        END IF;
    END IF;
END $$;
