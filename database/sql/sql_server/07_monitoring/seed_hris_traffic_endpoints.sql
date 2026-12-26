-- =============================================================================
-- Seed / Dump Endpoints HRIS (C:\xampp\htdocs\My_Script\hris\routes\api.php)
-- ke dbo.monitoring_traffic_endpoints
-- Jalankan secara manual di SSMS pada database db_sdnprojectmanagement
-- =============================================================================
USE [db_sdnprojectmanagement];
GO

SET NOCOUNT ON;

IF OBJECT_ID(N'dbo.monitoring_traffic_endpoints', N'U') IS NULL
BEGIN
    THROW 50001, 'Tabel dbo.monitoring_traffic_endpoints belum tersedia.', 1;
END;

DECLARE @DomainId BIGINT = NULL;

SELECT TOP 1 @DomainId = id
FROM dbo.monitoring_domains
WHERE is_active = 1
  AND (
      fqdn LIKE N'%hris%'
      OR app_label LIKE N'%HRIS%'
      OR source_project_title LIKE N'%HRIS%'
  )
ORDER BY id ASC;

IF @DomainId IS NULL
BEGIN
    SELECT TOP 1 @DomainId = id
    FROM dbo.monitoring_domains
    WHERE is_active = 1
    ORDER BY id ASC;
END;

IF @DomainId IS NULL
BEGIN
    THROW 50002, 'Belum ada domain aktif di dbo.monitoring_domains. Tambahkan domain terlebih dahulu.', 1;
END;

DECLARE @Now DATETIME2(0) = SYSDATETIME();

;WITH SeedEndpoints AS (
    SELECT method, endpoint_path, requests_24h, avg_latency_ms, status_2xx_pct, status_4xx_pct, status_5xx_pct, bandwidth_gb_24h
    FROM (VALUES
        -- Auth User (Sanctum)
        (N'GET',    N'/api/user',                               420,  18, 99.50, 0.50, 0.00, 0.08),

        -- Presensi Machine API Resource (PresensiController)
        (N'GET',    N'/api/presensimachine',                    360,  28, 99.40, 0.60, 0.00, 0.14),
        (N'POST',   N'/api/presensimachine',                    95,   52, 97.90, 2.10, 0.00, 0.05),
        (N'GET',    N'/api/presensimachine/{presensimachine}',  210,  22, 99.00, 1.00, 0.00, 0.06),
        (N'PUT',    N'/api/presensimachine/{presensimachine}',  48,   46, 98.00, 2.00, 0.00, 0.03),
        (N'DELETE', N'/api/presensimachine/{presensimachine}',  6,    34, 98.50, 1.50, 0.00, 0.01),

        -- Presensi Log & Fingerspot Revo Webhook
        (N'POST',   N'/api/presensi/log',                       1850, 35, 99.20, 0.70, 0.10, 0.42),
        (N'POST',   N'/api/presensi/receive-data',              6420, 44, 99.10, 0.80, 0.10, 1.65),

        -- ADMS Fingerprint Machine Endpoints (AdmsController)
        (N'ANY',    N'/api/iclock/cdata',                       9840, 32, 99.60, 0.35, 0.05, 2.15),
        (N'ANY',    N'/api/iclock/getrequest',                  8620, 19, 99.85, 0.15, 0.00, 0.74),
        (N'ANY',    N'/api/rawdump/{any?}',                     310,  26, 98.70, 1.20, 0.10, 0.18),

        -- Auto-Updater Public & Status Endpoints (UpdateController)
        (N'GET',    N'/api/update/check',                       540,  21, 99.80, 0.20, 0.00, 0.09),
        (N'GET',    N'/api/update/version',                     380,  15, 99.90, 0.10, 0.00, 0.04),
        (N'GET',    N'/api/update/list',                        160,  24, 99.50, 0.50, 0.00, 0.07),
        (N'GET',    N'/api/update/{version}',                   110,  20, 98.20, 1.80, 0.00, 0.03),

        -- Auto-Updater Protected Endpoints (auth:sanctum)
        (N'GET',    N'/api/update/history',                     95,   29, 99.40, 0.60, 0.00, 0.04),
        (N'GET',    N'/api/update/log/{id}',                    75,   25, 99.00, 1.00, 0.00, 0.03),
        (N'GET',    N'/api/update/status/{logId}',              240,  17, 99.60, 0.40, 0.00, 0.03),
        (N'POST',   N'/api/update/{version}/download',          14,   380, 95.00, 3.50, 1.50, 0.48),
        (N'POST',   N'/api/update/{version}/install',           12,   620, 94.00, 4.00, 2.00, 0.05),
        (N'POST',   N'/api/update/{version}/update-now',        10,   750, 93.00, 5.00, 2.00, 0.52)
    ) AS v(method, endpoint_path, requests_24h, avg_latency_ms, status_2xx_pct, status_4xx_pct, status_5xx_pct, bandwidth_gb_24h)
)
INSERT INTO dbo.monitoring_traffic_endpoints (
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
    @DomainId,
    s.method,
    s.endpoint_path,
    s.requests_24h,
    s.avg_latency_ms,
    s.status_2xx_pct,
    s.status_4xx_pct,
    s.status_5xx_pct,
    s.bandwidth_gb_24h,
    1,
    @Now,
    @Now
FROM SeedEndpoints s
WHERE NOT EXISTS (
    SELECT 1
    FROM dbo.monitoring_traffic_endpoints existing
    WHERE existing.domain_id = @DomainId
      AND existing.method = s.method
      AND existing.endpoint_path = s.endpoint_path
);

SELECT
    @DomainId AS target_domain_id,
    COUNT(*) AS total_endpoints_for_domain
FROM dbo.monitoring_traffic_endpoints
WHERE domain_id = @DomainId;
GO
