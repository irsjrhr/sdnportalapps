DO $$
DECLARE
    v_DomainId BIGINT := NULL;
    v_Now TIMESTAMP(0) := CURRENT_TIMESTAMP;
BEGIN
-- =============================================================================
-- Seed / Dump Endpoints SDN-MIDDLEWARE-API ke public.monitoring_traffic_endpoints
-- Jalankan secara manual di SSMS pada database db_sdnprojectmanagement
-- =============================================================================

IF to_regclass('public.monitoring_traffic_endpoints') IS NULL THEN
    RAISE EXCEPTION 'Tabel public.monitoring_traffic_endpoints belum tersedia.';
END IF;
SELECT id INTO v_DomainId FROM public.monitoring_domains
WHERE is_active = TRUE
  AND (
      fqdn LIKE '%sdn-middleware%'
      OR app_label LIKE '%MIDDLEWARE%'
      OR source_project_title LIKE '%MIDDLEWARE%'
  )
ORDER BY id ASC LIMIT 1;

IF v_DomainId IS NULL THEN
    SELECT id INTO v_DomainId FROM public.monitoring_domains
    WHERE is_active = TRUE
    ORDER BY id ASC LIMIT 1;
END IF;
IF v_DomainId IS NULL THEN
    RAISE EXCEPTION 'Belum ada domain aktif di public.monitoring_domains. Tambahkan domain terlebih dahulu.';
END IF;
WITH SeedEndpoints AS (
    SELECT method, endpoint_path, requests_24h, avg_latency_ms, status_2xx_pct, status_4xx_pct, status_5xx_pct, bandwidth_gb_24h
    FROM (VALUES
        -- Public & Auth
        ('GET',    '/api/v1/health',                                      1440, 12, 100.00, 0.00, 0.00, 0.05),
        ('POST',   '/api/v1/auth/login',                                  850,  48, 97.50,  2.30, 0.20, 0.42),
        ('POST',   '/api/v1/auth/logout',                                 320,  22, 99.70,  0.30, 0.00, 0.12),
        ('POST',   '/api/v1/auth/refresh',                                640,  28, 99.10,  0.80, 0.10, 0.25),

        -- IAM Module
        ('GET',    '/api/v1/auth/iam/profile',                            480,  24, 99.80,  0.20, 0.00, 0.18),
        ('PUT',    '/api/v1/auth/iam/profile',                            45,   42, 98.50,  1.50, 0.00, 0.04),
        ('GET',    '/api/v1/auth/iam/users',                              310,  35, 99.40,  0.50, 0.10, 0.30),
        ('POST',   '/api/v1/auth/iam/users',                              28,   65, 96.40,  3.60, 0.00, 0.03),
        ('PUT',    '/api/v1/auth/iam/users',                              36,   54, 97.20,  2.80, 0.00, 0.04),
        ('DELETE', '/api/v1/auth/iam/users',                              8,    40, 98.00,  2.00, 0.00, 0.01),
        ('GET',    '/api/v1/auth/iam/roles',                              190,  26, 99.60,  0.40, 0.00, 0.12),
        ('POST',   '/api/v1/auth/iam/roles',                              12,   48, 98.00,  2.00, 0.00, 0.01),
        ('PUT',    '/api/v1/auth/iam/roles',                              18,   45, 98.50,  1.50, 0.00, 0.02),
        ('DELETE', '/api/v1/auth/iam/roles',                              5,    38, 99.00,  1.00, 0.00, 0.01),
        ('GET',    '/api/v1/auth/iam/permissions',                        240,  24, 99.70,  0.30, 0.00, 0.16),
        ('POST',   '/api/v1/auth/iam/permissions',                        15,   44, 98.50,  1.50, 0.00, 0.02),
        ('PUT',    '/api/v1/auth/iam/permissions',                        14,   42, 98.50,  1.50, 0.00, 0.01),
        ('DELETE', '/api/v1/auth/iam/permissions',                        4,    36, 99.00,  1.00, 0.00, 0.01),

        -- Master Data: Organization
        ('GET',    '/api/v1/master-data/organization/principals',         520,  32, 99.60,  0.30, 0.10, 0.45),
        ('GET',    '/api/v1/master-data/organization/principals/{id}',    210,  24, 99.50,  0.50, 0.00, 0.15),
        ('POST',   '/api/v1/master-data/organization/principals',         25,   52, 98.00,  2.00, 0.00, 0.03),
        ('PUT',    '/api/v1/master-data/organization/principals/{id}',    32,   48, 98.40,  1.60, 0.00, 0.04),
        ('DELETE', '/api/v1/master-data/organization/principals/{id}',    6,    40, 99.00,  1.00, 0.00, 0.01),

        ('GET',    '/api/v1/master-data/organization/branches',           680,  34, 99.60,  0.30, 0.10, 0.58),
        ('GET',    '/api/v1/master-data/organization/branches/{id}',      290,  22, 99.50,  0.50, 0.00, 0.18),
        ('POST',   '/api/v1/master-data/organization/branches',           22,   55, 98.20,  1.80, 0.00, 0.03),
        ('PUT',    '/api/v1/master-data/organization/branches/{id}',      40,   49, 98.50,  1.50, 0.00, 0.05),
        ('DELETE', '/api/v1/master-data/organization/branches/{id}',      5,    38, 99.00,  1.00, 0.00, 0.01),

        ('GET',    '/api/v1/master-data/organization/branch-principals',      340, 30, 99.70, 0.30, 0.00, 0.28),
        ('GET',    '/api/v1/master-data/organization/branch-principals/{id}', 140, 22, 99.60, 0.40, 0.00, 0.10),

        -- Master Data: Customer
        ('GET',    '/api/v1/master-data/customer/customers',              1850, 62, 99.20,  0.60, 0.20, 3.40),
        ('POST',   '/api/v1/master-data/customer/customers/bulk',         45,   280,96.80,  2.50, 0.70, 1.85),
        ('GET',    '/api/v1/master-data/customer/customers/{id}',         920,  28, 99.40,  0.50, 0.10, 0.75),
        ('POST',   '/api/v1/master-data/customer/customers',              110,  72, 97.90,  1.90, 0.20, 0.18),
        ('PUT',    '/api/v1/master-data/customer/customers/{id}',         165,  64, 98.30,  1.50, 0.20, 0.24),
        ('DELETE', '/api/v1/master-data/customer/customers/{id}',         12,   48, 98.50,  1.50, 0.00, 0.02),

        ('GET',    '/api/v1/master-data/customer/addresses',              740,  44, 99.40,  0.50, 0.10, 0.92),
        ('GET',    '/api/v1/master-data/customer/addresses/{id}',         310,  25, 99.50,  0.50, 0.00, 0.22),
        ('POST',   '/api/v1/master-data/customer/addresses',              85,   58, 98.20,  1.60, 0.20, 0.11),
        ('PUT',    '/api/v1/master-data/customer/addresses/{id}',         95,   52, 98.50,  1.40, 0.10, 0.12),
        ('DELETE', '/api/v1/master-data/customer/addresses/{id}',         10,   40, 99.00,  1.00, 0.00, 0.01),

        ('GET',    '/api/v1/master-data/customer/contacts',               560,  38, 99.50,  0.40, 0.10, 0.54),
        ('GET',    '/api/v1/master-data/customer/contacts/{id}',          220,  24, 99.60,  0.40, 0.00, 0.14),
        ('POST',   '/api/v1/master-data/customer/contacts',               60,   49, 98.40,  1.50, 0.10, 0.07),
        ('PUT',    '/api/v1/master-data/customer/contacts/{id}',          72,   46, 98.60,  1.30, 0.10, 0.08),
        ('DELETE', '/api/v1/master-data/customer/contacts/{id}',          8,    38, 99.00,  1.00, 0.00, 0.01),

        ('GET',    '/api/v1/master-data/customer/taxes',                  410,  34, 99.60,  0.30, 0.10, 0.38),
        ('GET',    '/api/v1/master-data/customer/taxes/{id}',             175,  22, 99.60,  0.40, 0.00, 0.12),
        ('POST',   '/api/v1/master-data/customer/taxes',                  35,   46, 98.50,  1.40, 0.10, 0.04),
        ('PUT',    '/api/v1/master-data/customer/taxes/{id}',             42,   44, 98.70,  1.20, 0.10, 0.05),
        ('DELETE', '/api/v1/master-data/customer/taxes/{id}',             5,    36, 99.00,  1.00, 0.00, 0.01),

        ('GET',    '/api/v1/master-data/customer/identities',             390,  33, 99.50,  0.40, 0.10, 0.36),
        ('GET',    '/api/v1/master-data/customer/identities/{id}',        160,  22, 99.60,  0.40, 0.00, 0.11),
        ('POST',   '/api/v1/master-data/customer/identities',             30,   45, 98.60,  1.30, 0.10, 0.04),
        ('PUT',    '/api/v1/master-data/customer/identities/{id}',        38,   43, 98.70,  1.20, 0.10, 0.05),
        ('DELETE', '/api/v1/master-data/customer/identities/{id}',        4,    35, 99.00,  1.00, 0.00, 0.01),

        ('GET',    '/api/v1/master-data/customer/credits',                490,  36, 99.50,  0.40, 0.10, 0.44),
        ('GET',    '/api/v1/master-data/customer/credits/{id}',           215,  24, 99.60,  0.40, 0.00, 0.14),
        ('POST',   '/api/v1/master-data/customer/credits',                40,   48, 98.40,  1.50, 0.10, 0.05),
        ('PUT',    '/api/v1/master-data/customer/credits/{id}',           55,   45, 98.60,  1.30, 0.10, 0.06),
        ('DELETE', '/api/v1/master-data/customer/credits/{id}',           6,    36, 99.00,  1.00, 0.00, 0.01),

        -- Master Data: Product
        ('GET',    '/api/v1/master-data/product/categories',              620,  28, 99.70,  0.30, 0.00, 0.48),
        ('GET',    '/api/v1/master-data/product/categories/{id}',         180,  20, 99.70,  0.30, 0.00, 0.11),
        ('POST',   '/api/v1/master-data/product/categories',              18,   44, 98.80,  1.20, 0.00, 0.02),
        ('PUT',    '/api/v1/master-data/product/categories/{id}',         24,   42, 98.80,  1.20, 0.00, 0.03),
        ('DELETE', '/api/v1/master-data/product/categories/{id}',         4,    35, 99.00,  1.00, 0.00, 0.01),

        ('GET',    '/api/v1/master-data/product/products',                1420, 48, 99.40,  0.50, 0.10, 2.25),
        ('GET',    '/api/v1/master-data/product/products/{id}',           680,  26, 99.50,  0.40, 0.10, 0.56),
        ('POST',   '/api/v1/master-data/product/products',                48,   58, 98.20,  1.60, 0.20, 0.08),
        ('PUT',    '/api/v1/master-data/product/products/{id}',           65,   52, 98.50,  1.40, 0.10, 0.10),
        ('DELETE', '/api/v1/master-data/product/products/{id}',           8,    40, 99.00,  1.00, 0.00, 0.01),

        ('GET',    '/api/v1/master-data/product/materials',               980,  42, 99.50,  0.40, 0.10, 1.35),
        ('GET',    '/api/v1/master-data/product/materials/{id}',          410,  24, 99.60,  0.40, 0.00, 0.32),
        ('POST',   '/api/v1/master-data/product/materials',               32,   52, 98.40,  1.50, 0.10, 0.05),
        ('PUT',    '/api/v1/master-data/product/materials/{id}',          44,   48, 98.60,  1.30, 0.10, 0.06),
        ('DELETE', '/api/v1/master-data/product/materials/{id}',          5,    38, 99.00,  1.00, 0.00, 0.01),

        -- Master Data: Warehouse
        ('GET',    '/api/v1/master-data/warehouse/warehouses',            710,  32, 99.60,  0.30, 0.10, 0.62),
        ('GET',    '/api/v1/master-data/warehouse/warehouses/{id}',       280,  22, 99.60,  0.40, 0.00, 0.18),
        ('POST',   '/api/v1/master-data/warehouse/warehouses',            15,   48, 98.60,  1.40, 0.00, 0.02),
        ('PUT',    '/api/v1/master-data/warehouse/warehouses/{id}',       22,   44, 98.80,  1.20, 0.00, 0.03),
        ('DELETE', '/api/v1/master-data/warehouse/warehouses/{id}',       4,    36, 99.00,  1.00, 0.00, 0.01),

        ('GET',    '/api/v1/master-data/warehouse/zones',                 430,  29, 99.60,  0.40, 0.00, 0.34),
        ('GET',    '/api/v1/master-data/warehouse/zones/{id}',            155,  21, 99.70,  0.30, 0.00, 0.10),
        ('POST',   '/api/v1/master-data/warehouse/zones',                 12,   44, 98.80,  1.20, 0.00, 0.02),
        ('PUT',    '/api/v1/master-data/warehouse/zones/{id}',            18,   42, 98.80,  1.20, 0.00, 0.02),
        ('DELETE', '/api/v1/master-data/warehouse/zones/{id}',            3,    34, 99.00,  1.00, 0.00, 0.01),

        ('GET',    '/api/v1/master-data/warehouse/stock-levels',          1650, 56, 99.40,  0.50, 0.10, 2.80),
        ('GET',    '/api/v1/master-data/warehouse/stock-levels/{id}',     540,  26, 99.50,  0.50, 0.00, 0.42),

        -- Master Data: Sales
        ('GET',    '/api/v1/master-data/sales/salesmen',                  590,  34, 99.50,  0.40, 0.10, 0.56),
        ('GET',    '/api/v1/master-data/sales/salesmen/{id}',             230,  23, 99.60,  0.40, 0.00, 0.15),
        ('POST',   '/api/v1/master-data/sales/salesmen',                  20,   48, 98.50,  1.40, 0.10, 0.03),
        ('PUT',    '/api/v1/master-data/sales/salesmen/{id}',             28,   45, 98.70,  1.20, 0.10, 0.04),
        ('DELETE', '/api/v1/master-data/sales/salesmen/{id}',             4,    36, 99.00,  1.00, 0.00, 0.01),

        ('GET',    '/api/v1/master-data/sales/sales-channels',            380,  26, 99.70,  0.30, 0.00, 0.25),
        ('GET',    '/api/v1/master-data/sales/sales-channels/{id}',       120,  20, 99.70,  0.30, 0.00, 0.08),
        ('POST',   '/api/v1/master-data/sales/sales-channels',            10,   42, 98.80,  1.20, 0.00, 0.01),
        ('PUT',    '/api/v1/master-data/sales/sales-channels/{id}',       14,   40, 98.80,  1.20, 0.00, 0.02),
        ('DELETE', '/api/v1/master-data/sales/sales-channels/{id}',       3,    34, 99.00,  1.00, 0.00, 0.01),

        -- Master Data: Region (Read-Only)
        ('GET',    '/api/v1/master-data/region/provinces',                290,  20, 99.90,  0.10, 0.00, 0.18),
        ('GET',    '/api/v1/master-data/region/provinces/{id}',           95,   18, 99.80,  0.20, 0.00, 0.05),
        ('GET',    '/api/v1/master-data/region/cities',                   420,  24, 99.80,  0.20, 0.00, 0.35),
        ('GET',    '/api/v1/master-data/region/cities/{id}',              140,  19, 99.80,  0.20, 0.00, 0.08),
        ('GET',    '/api/v1/master-data/region/districts',                510,  28, 99.70,  0.30, 0.00, 0.48),
        ('GET',    '/api/v1/master-data/region/districts/{id}',           165,  20, 99.70,  0.30, 0.00, 0.10),
        ('GET',    '/api/v1/master-data/region/villages',                 640,  36, 99.60,  0.40, 0.00, 0.85),
        ('GET',    '/api/v1/master-data/region/villages/{id}',            180,  22, 99.60,  0.40, 0.00, 0.12),

        -- Reconciliation (SND vs zH): Dashboard
        ('GET',    '/api/v1/reconciliation/dashboard',                    540,  85, 99.10,  0.70, 0.20, 1.15),
        ('GET',    '/api/v1/reconciliation/dashboard/metrics',            620,  64, 99.30,  0.50, 0.20, 0.52),
        ('GET',    '/api/v1/reconciliation/dashboard/cockpit',            480,  78, 99.20,  0.60, 0.20, 0.68),
        ('GET',    '/api/v1/reconciliation/dashboard/filter-options',     390,  34, 99.70,  0.30, 0.00, 0.24),
        ('GET',    '/api/v1/reconciliation/dashboard/records',            890,  112,98.90,  0.80, 0.30, 2.45),
        ('POST',   '/api/v1/reconciliation/dashboard/generate',           24,   950,95.80,  2.50, 1.70, 0.38),

        -- Reconciliation: Raw Master
        ('GET',    '/api/v1/reconciliation/raw-master',                   210,  48, 99.50,  0.40, 0.10, 0.28),
        ('GET',    '/api/v1/reconciliation/raw-master/metrics',           240,  42, 99.60,  0.40, 0.00, 0.18),
        ('GET',    '/api/v1/reconciliation/raw-master/records',           460,  94, 99.10,  0.70, 0.20, 1.65),
        ('POST',   '/api/v1/reconciliation/raw-master/upload',            14,   1250,94.50, 3.50, 2.00, 4.20),
        ('GET',    '/api/v1/reconciliation/raw-master/template',          32,   65, 99.80,  0.20, 0.00, 0.95),

        -- Reconciliation: Raw S&D
        ('GET',    '/api/v1/reconciliation/raw-snd',                      260,  52, 99.40,  0.50, 0.10, 0.32),
        ('GET',    '/api/v1/reconciliation/raw-snd/metrics',              280,  44, 99.50,  0.40, 0.10, 0.22),
        ('GET',    '/api/v1/reconciliation/raw-snd/records',              520,  105,99.00,  0.80, 0.20, 1.92),
        ('POST',   '/api/v1/reconciliation/raw-snd/upload',               18,   1180,95.20, 3.10, 1.70, 3.85),
        ('GET',    '/api/v1/reconciliation/raw-snd/template',             28,   58, 99.80,  0.20, 0.00, 0.45),

        -- Reconciliation: Raw zH
        ('GET',    '/api/v1/reconciliation/raw-zh',                       250,  50, 99.40,  0.50, 0.10, 0.30),
        ('GET',    '/api/v1/reconciliation/raw-zh/metrics',               270,  42, 99.50,  0.40, 0.10, 0.20),
        ('GET',    '/api/v1/reconciliation/raw-zh/records',               510,  98, 99.10,  0.70, 0.20, 1.88),
        ('POST',   '/api/v1/reconciliation/raw-zh/upload',                16,   1120,95.40, 3.00, 1.60, 3.60),
        ('GET',    '/api/v1/reconciliation/raw-zh/template',              26,   54, 99.80,  0.20, 0.00, 0.42),

        -- Reconciliation: Audit Logs
        ('GET',    '/api/v1/reconciliation/logs',                         195,  38, 99.60,  0.40, 0.00, 0.26),
        ('GET',    '/api/v1/reconciliation/logs/{id}',                    85,   24, 99.50,  0.50, 0.00, 0.08),
        ('DELETE', '/api/v1/reconciliation/logs/{id}',                    6,    36, 99.00,  1.00, 0.00, 0.01),
        ('POST',   '/api/v1/reconciliation/logs/{id}/restore',            3,    38, 99.00,  1.00, 0.00, 0.01)
    ) AS v(method, endpoint_path, requests_24h, avg_latency_ms, status_2xx_pct, status_4xx_pct, status_5xx_pct, bandwidth_gb_24h)
)
INSERT INTO public.monitoring_traffic_endpoints (
    domain_id,
    method,
    endpoint_path,
    requests_24h,
    avg_latency_ms,
    status_2xx_pct,
    status_4xx_pct,
    status_5xx_pct,
    bandwidth_gb_24h,
    is_active,
    created_at,
    updated_at
)
SELECT
    v_DomainId, s.method, s.endpoint_path, s.requests_24h, s.avg_latency_ms, s.status_2xx_pct, s.status_4xx_pct, s.status_5xx_pct, s.bandwidth_gb_24h, TRUE, v_Now, v_Now
FROM SeedEndpoints s
WHERE NOT EXISTS (
    SELECT 1
    FROM public.monitoring_traffic_endpoints existing
    WHERE existing.domain_id = v_DomainId
      AND existing.method = s.method
      AND existing.endpoint_path = s.endpoint_path
);
END $$;
