-- =============================================================================
-- Seed / Dump Endpoints HRIS (C:\xampp\htdocs\My_Script\hris\routes\api.php)
-- ke public.monitoring_traffic_endpoints
-- Jalankan secara manual di SSMS pada database db_sdnprojectmanagement
-- =============================================================================

DO $$
DECLARE
    v_DomainId BIGINT := NULL;
    v_Now TIMESTAMP(0) := CURRENT_TIMESTAMP;
BEGIN
IF to_regclass('public.monitoring_traffic_endpoints') IS NULL THEN
    RAISE EXCEPTION 'Tabel public.monitoring_traffic_endpoints belum tersedia.';
END IF;
SELECT id INTO v_DomainId FROM public.monitoring_domains
WHERE is_active = TRUE
  AND (
      fqdn LIKE '%hris%'
      OR app_label LIKE '%HRIS%'
      OR source_project_title LIKE '%HRIS%'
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
        -- Auth User (Sanctum)
        ('GET',    '/api/user',                               420,  18, 99.50, 0.50, 0.00, 0.08),

        -- Presensi Machine API Resource (PresensiController)
        ('GET',    '/api/presensimachine',                    360,  28, 99.40, 0.60, 0.00, 0.14),
        ('POST',   '/api/presensimachine',                    95,   52, 97.90, 2.10, 0.00, 0.05),
        ('GET',    '/api/presensimachine/{presensimachine}',  210,  22, 99.00, 1.00, 0.00, 0.06),
        ('PUT',    '/api/presensimachine/{presensimachine}',  48,   46, 98.00, 2.00, 0.00, 0.03),
        ('DELETE', '/api/presensimachine/{presensimachine}',  6,    34, 98.50, 1.50, 0.00, 0.01),

        -- Presensi Log & Fingerspot Revo Webhook
        ('POST',   '/api/presensi/log',                       1850, 35, 99.20, 0.70, 0.10, 0.42),
        ('POST',   '/api/presensi/receive-data',              6420, 44, 99.10, 0.80, 0.10, 1.65),

        -- ADMS Fingerprint Machine Endpoints (AdmsController)
        ('ANY',    '/api/iclock/cdata',                       9840, 32, 99.60, 0.35, 0.05, 2.15),
        ('ANY',    '/api/iclock/getrequest',                  8620, 19, 99.85, 0.15, 0.00, 0.74),
        ('ANY',    '/api/rawdump/{any?}',                     310,  26, 98.70, 1.20, 0.10, 0.18),

        -- Auto-Updater Public & Status Endpoints (UpdateController)
        ('GET',    '/api/update/check',                       540,  21, 99.80, 0.20, 0.00, 0.09),
        ('GET',    '/api/update/version',                     380,  15, 99.90, 0.10, 0.00, 0.04),
        ('GET',    '/api/update/list',                        160,  24, 99.50, 0.50, 0.00, 0.07),
        ('GET',    '/api/update/{version}',                   110,  20, 98.20, 1.80, 0.00, 0.03),

        -- Auto-Updater Protected Endpoints (auth:sanctum)
        ('GET',    '/api/update/history',                     95,   29, 99.40, 0.60, 0.00, 0.04),
        ('GET',    '/api/update/log/{id}',                    75,   25, 99.00, 1.00, 0.00, 0.03),
        ('GET',    '/api/update/status/{logId}',              240,  17, 99.60, 0.40, 0.00, 0.03),
        ('POST',   '/api/update/{version}/download',          14,   380, 95.00, 3.50, 1.50, 0.48),
        ('POST',   '/api/update/{version}/install',           12,   620, 94.00, 4.00, 2.00, 0.05),
        ('POST',   '/api/update/{version}/update-now',        10,   750, 93.00, 5.00, 2.00, 0.52)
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
