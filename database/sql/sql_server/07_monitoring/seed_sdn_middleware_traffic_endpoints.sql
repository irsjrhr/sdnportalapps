-- =============================================================================
-- Seed / Dump Endpoints SDN-MIDDLEWARE-API ke dbo.monitoring_traffic_endpoints
-- Jalankan secara manual di SSMS pada database db_sdnprojectmanagement
-- =============================================================================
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
      fqdn LIKE N'%sdn-middleware%'
      OR app_label LIKE N'%MIDDLEWARE%'
      OR source_project_title LIKE N'%MIDDLEWARE%'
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
        -- Public & Auth
        (N'GET',    N'/api/v1/health',                                      1440, 12, 100.00, 0.00, 0.00, 0.05),
        (N'POST',   N'/api/v1/auth/login',                                  850,  48, 97.50,  2.30, 0.20, 0.42),
        (N'POST',   N'/api/v1/auth/logout',                                 320,  22, 99.70,  0.30, 0.00, 0.12),
        (N'POST',   N'/api/v1/auth/refresh',                                640,  28, 99.10,  0.80, 0.10, 0.25),

        -- IAM Module
        (N'GET',    N'/api/v1/auth/iam/profile',                            480,  24, 99.80,  0.20, 0.00, 0.18),
        (N'PUT',    N'/api/v1/auth/iam/profile',                            45,   42, 98.50,  1.50, 0.00, 0.04),
        (N'GET',    N'/api/v1/auth/iam/users',                              310,  35, 99.40,  0.50, 0.10, 0.30),
        (N'POST',   N'/api/v1/auth/iam/users',                              28,   65, 96.40,  3.60, 0.00, 0.03),
        (N'PUT',    N'/api/v1/auth/iam/users',                              36,   54, 97.20,  2.80, 0.00, 0.04),
        (N'DELETE', N'/api/v1/auth/iam/users',                              8,    40, 98.00,  2.00, 0.00, 0.01),
        (N'GET',    N'/api/v1/auth/iam/roles',                              190,  26, 99.60,  0.40, 0.00, 0.12),
        (N'POST',   N'/api/v1/auth/iam/roles',                              12,   48, 98.00,  2.00, 0.00, 0.01),
        (N'PUT',    N'/api/v1/auth/iam/roles',                              18,   45, 98.50,  1.50, 0.00, 0.02),
        (N'DELETE', N'/api/v1/auth/iam/roles',                              5,    38, 99.00,  1.00, 0.00, 0.01),
        (N'GET',    N'/api/v1/auth/iam/permissions',                        240,  24, 99.70,  0.30, 0.00, 0.16),
        (N'POST',   N'/api/v1/auth/iam/permissions',                        15,   44, 98.50,  1.50, 0.00, 0.02),
        (N'PUT',    N'/api/v1/auth/iam/permissions',                        14,   42, 98.50,  1.50, 0.00, 0.01),
        (N'DELETE', N'/api/v1/auth/iam/permissions',                        4,    36, 99.00,  1.00, 0.00, 0.01),

        -- Master Data: Organization
        (N'GET',    N'/api/v1/master-data/organization/principals',         520,  32, 99.60,  0.30, 0.10, 0.45),
        (N'GET',    N'/api/v1/master-data/organization/principals/{id}',    210,  24, 99.50,  0.50, 0.00, 0.15),
        (N'POST',   N'/api/v1/master-data/organization/principals',         25,   52, 98.00,  2.00, 0.00, 0.03),
        (N'PUT',    N'/api/v1/master-data/organization/principals/{id}',    32,   48, 98.40,  1.60, 0.00, 0.04),
        (N'DELETE', N'/api/v1/master-data/organization/principals/{id}',    6,    40, 99.00,  1.00, 0.00, 0.01),

        (N'GET',    N'/api/v1/master-data/organization/branches',           680,  34, 99.60,  0.30, 0.10, 0.58),
        (N'GET',    N'/api/v1/master-data/organization/branches/{id}',      290,  22, 99.50,  0.50, 0.00, 0.18),
        (N'POST',   N'/api/v1/master-data/organization/branches',           22,   55, 98.20,  1.80, 0.00, 0.03),
        (N'PUT',    N'/api/v1/master-data/organization/branches/{id}',      40,   49, 98.50,  1.50, 0.00, 0.05),
        (N'DELETE', N'/api/v1/master-data/organization/branches/{id}',      5,    38, 99.00,  1.00, 0.00, 0.01),

        (N'GET',    N'/api/v1/master-data/organization/branch-principals',      340, 30, 99.70, 0.30, 0.00, 0.28),
        (N'GET',    N'/api/v1/master-data/organization/branch-principals/{id}', 140, 22, 99.60, 0.40, 0.00, 0.10),

        -- Master Data: Customer
        (N'GET',    N'/api/v1/master-data/customer/customers',              1850, 62, 99.20,  0.60, 0.20, 3.40),
        (N'POST',   N'/api/v1/master-data/customer/customers/bulk',         45,   280,96.80,  2.50, 0.70, 1.85),
        (N'GET',    N'/api/v1/master-data/customer/customers/{id}',         920,  28, 99.40,  0.50, 0.10, 0.75),
        (N'POST',   N'/api/v1/master-data/customer/customers',              110,  72, 97.90,  1.90, 0.20, 0.18),
        (N'PUT',    N'/api/v1/master-data/customer/customers/{id}',         165,  64, 98.30,  1.50, 0.20, 0.24),
        (N'DELETE', N'/api/v1/master-data/customer/customers/{id}',         12,   48, 98.50,  1.50, 0.00, 0.02),

        (N'GET',    N'/api/v1/master-data/customer/addresses',              740,  44, 99.40,  0.50, 0.10, 0.92),
        (N'GET',    N'/api/v1/master-data/customer/addresses/{id}',         310,  25, 99.50,  0.50, 0.00, 0.22),
        (N'POST',   N'/api/v1/master-data/customer/addresses',              85,   58, 98.20,  1.60, 0.20, 0.11),
        (N'PUT',    N'/api/v1/master-data/customer/addresses/{id}',         95,   52, 98.50,  1.40, 0.10, 0.12),
        (N'DELETE', N'/api/v1/master-data/customer/addresses/{id}',         10,   40, 99.00,  1.00, 0.00, 0.01),

        (N'GET',    N'/api/v1/master-data/customer/contacts',               560,  38, 99.50,  0.40, 0.10, 0.54),
        (N'GET',    N'/api/v1/master-data/customer/contacts/{id}',          220,  24, 99.60,  0.40, 0.00, 0.14),
        (N'POST',   N'/api/v1/master-data/customer/contacts',               60,   49, 98.40,  1.50, 0.10, 0.07),
        (N'PUT',    N'/api/v1/master-data/customer/contacts/{id}',          72,   46, 98.60,  1.30, 0.10, 0.08),
        (N'DELETE', N'/api/v1/master-data/customer/contacts/{id}',          8,    38, 99.00,  1.00, 0.00, 0.01),

        (N'GET',    N'/api/v1/master-data/customer/taxes',                  410,  34, 99.60,  0.30, 0.10, 0.38),
        (N'GET',    N'/api/v1/master-data/customer/taxes/{id}',             175,  22, 99.60,  0.40, 0.00, 0.12),
        (N'POST',   N'/api/v1/master-data/customer/taxes',                  35,   46, 98.50,  1.40, 0.10, 0.04),
        (N'PUT',    N'/api/v1/master-data/customer/taxes/{id}',             42,   44, 98.70,  1.20, 0.10, 0.05),
        (N'DELETE', N'/api/v1/master-data/customer/taxes/{id}',             5,    36, 99.00,  1.00, 0.00, 0.01),

        (N'GET',    N'/api/v1/master-data/customer/identities',             390,  33, 99.50,  0.40, 0.10, 0.36),
        (N'GET',    N'/api/v1/master-data/customer/identities/{id}',        160,  22, 99.60,  0.40, 0.00, 0.11),
        (N'POST',   N'/api/v1/master-data/customer/identities',             30,   45, 98.60,  1.30, 0.10, 0.04),
        (N'PUT',    N'/api/v1/master-data/customer/identities/{id}',        38,   43, 98.70,  1.20, 0.10, 0.05),
        (N'DELETE', N'/api/v1/master-data/customer/identities/{id}',        4,    35, 99.00,  1.00, 0.00, 0.01),

        (N'GET',    N'/api/v1/master-data/customer/credits',                490,  36, 99.50,  0.40, 0.10, 0.44),
        (N'GET',    N'/api/v1/master-data/customer/credits/{id}',           215,  24, 99.60,  0.40, 0.00, 0.14),
        (N'POST',   N'/api/v1/master-data/customer/credits',                40,   48, 98.40,  1.50, 0.10, 0.05),
        (N'PUT',    N'/api/v1/master-data/customer/credits/{id}',           55,   45, 98.60,  1.30, 0.10, 0.06),
        (N'DELETE', N'/api/v1/master-data/customer/credits/{id}',           6,    36, 99.00,  1.00, 0.00, 0.01),

        -- Master Data: Product
        (N'GET',    N'/api/v1/master-data/product/categories',              620,  28, 99.70,  0.30, 0.00, 0.48),
        (N'GET',    N'/api/v1/master-data/product/categories/{id}',         180,  20, 99.70,  0.30, 0.00, 0.11),
        (N'POST',   N'/api/v1/master-data/product/categories',              18,   44, 98.80,  1.20, 0.00, 0.02),
        (N'PUT',    N'/api/v1/master-data/product/categories/{id}',         24,   42, 98.80,  1.20, 0.00, 0.03),
        (N'DELETE', N'/api/v1/master-data/product/categories/{id}',         4,    35, 99.00,  1.00, 0.00, 0.01),

        (N'GET',    N'/api/v1/master-data/product/products',                1420, 48, 99.40,  0.50, 0.10, 2.25),
        (N'GET',    N'/api/v1/master-data/product/products/{id}',           680,  26, 99.50,  0.40, 0.10, 0.56),
        (N'POST',   N'/api/v1/master-data/product/products',                48,   58, 98.20,  1.60, 0.20, 0.08),
        (N'PUT',    N'/api/v1/master-data/product/products/{id}',           65,   52, 98.50,  1.40, 0.10, 0.10),
        (N'DELETE', N'/api/v1/master-data/product/products/{id}',           8,    40, 99.00,  1.00, 0.00, 0.01),

        (N'GET',    N'/api/v1/master-data/product/materials',               980,  42, 99.50,  0.40, 0.10, 1.35),
        (N'GET',    N'/api/v1/master-data/product/materials/{id}',          410,  24, 99.60,  0.40, 0.00, 0.32),
        (N'POST',   N'/api/v1/master-data/product/materials',               32,   52, 98.40,  1.50, 0.10, 0.05),
        (N'PUT',    N'/api/v1/master-data/product/materials/{id}',          44,   48, 98.60,  1.30, 0.10, 0.06),
        (N'DELETE', N'/api/v1/master-data/product/materials/{id}',          5,    38, 99.00,  1.00, 0.00, 0.01),

        -- Master Data: Warehouse
        (N'GET',    N'/api/v1/master-data/warehouse/warehouses',            710,  32, 99.60,  0.30, 0.10, 0.62),
        (N'GET',    N'/api/v1/master-data/warehouse/warehouses/{id}',       280,  22, 99.60,  0.40, 0.00, 0.18),
        (N'POST',   N'/api/v1/master-data/warehouse/warehouses',            15,   48, 98.60,  1.40, 0.00, 0.02),
        (N'PUT',    N'/api/v1/master-data/warehouse/warehouses/{id}',       22,   44, 98.80,  1.20, 0.00, 0.03),
        (N'DELETE', N'/api/v1/master-data/warehouse/warehouses/{id}',       4,    36, 99.00,  1.00, 0.00, 0.01),

        (N'GET',    N'/api/v1/master-data/warehouse/zones',                 430,  29, 99.60,  0.40, 0.00, 0.34),
        (N'GET',    N'/api/v1/master-data/warehouse/zones/{id}',            155,  21, 99.70,  0.30, 0.00, 0.10),
        (N'POST',   N'/api/v1/master-data/warehouse/zones',                 12,   44, 98.80,  1.20, 0.00, 0.02),
        (N'PUT',    N'/api/v1/master-data/warehouse/zones/{id}',            18,   42, 98.80,  1.20, 0.00, 0.02),
        (N'DELETE', N'/api/v1/master-data/warehouse/zones/{id}',            3,    34, 99.00,  1.00, 0.00, 0.01),

        (N'GET',    N'/api/v1/master-data/warehouse/stock-levels',          1650, 56, 99.40,  0.50, 0.10, 2.80),
        (N'GET',    N'/api/v1/master-data/warehouse/stock-levels/{id}',     540,  26, 99.50,  0.50, 0.00, 0.42),

        -- Master Data: Sales
        (N'GET',    N'/api/v1/master-data/sales/salesmen',                  590,  34, 99.50,  0.40, 0.10, 0.56),
        (N'GET',    N'/api/v1/master-data/sales/salesmen/{id}',             230,  23, 99.60,  0.40, 0.00, 0.15),
        (N'POST',   N'/api/v1/master-data/sales/salesmen',                  20,   48, 98.50,  1.40, 0.10, 0.03),
        (N'PUT',    N'/api/v1/master-data/sales/salesmen/{id}',             28,   45, 98.70,  1.20, 0.10, 0.04),
        (N'DELETE', N'/api/v1/master-data/sales/salesmen/{id}',             4,    36, 99.00,  1.00, 0.00, 0.01),

        (N'GET',    N'/api/v1/master-data/sales/sales-channels',            380,  26, 99.70,  0.30, 0.00, 0.25),
        (N'GET',    N'/api/v1/master-data/sales/sales-channels/{id}',       120,  20, 99.70,  0.30, 0.00, 0.08),
        (N'POST',   N'/api/v1/master-data/sales/sales-channels',            10,   42, 98.80,  1.20, 0.00, 0.01),
        (N'PUT',    N'/api/v1/master-data/sales/sales-channels/{id}',       14,   40, 98.80,  1.20, 0.00, 0.02),
        (N'DELETE', N'/api/v1/master-data/sales/sales-channels/{id}',       3,    34, 99.00,  1.00, 0.00, 0.01),

        -- Master Data: Region (Read-Only)
        (N'GET',    N'/api/v1/master-data/region/provinces',                290,  20, 99.90,  0.10, 0.00, 0.18),
        (N'GET',    N'/api/v1/master-data/region/provinces/{id}',           95,   18, 99.80,  0.20, 0.00, 0.05),
        (N'GET',    N'/api/v1/master-data/region/cities',                   420,  24, 99.80,  0.20, 0.00, 0.35),
        (N'GET',    N'/api/v1/master-data/region/cities/{id}',              140,  19, 99.80,  0.20, 0.00, 0.08),
        (N'GET',    N'/api/v1/master-data/region/districts',                510,  28, 99.70,  0.30, 0.00, 0.48),
        (N'GET',    N'/api/v1/master-data/region/districts/{id}',           165,  20, 99.70,  0.30, 0.00, 0.10),
        (N'GET',    N'/api/v1/master-data/region/villages',                 640,  36, 99.60,  0.40, 0.00, 0.85),
        (N'GET',    N'/api/v1/master-data/region/villages/{id}',            180,  22, 99.60,  0.40, 0.00, 0.12),

        -- Reconciliation (SND vs zH): Dashboard
        (N'GET',    N'/api/v1/reconciliation/dashboard',                    540,  85, 99.10,  0.70, 0.20, 1.15),
        (N'GET',    N'/api/v1/reconciliation/dashboard/metrics',            620,  64, 99.30,  0.50, 0.20, 0.52),
        (N'GET',    N'/api/v1/reconciliation/dashboard/cockpit',            480,  78, 99.20,  0.60, 0.20, 0.68),
        (N'GET',    N'/api/v1/reconciliation/dashboard/filter-options',     390,  34, 99.70,  0.30, 0.00, 0.24),
        (N'GET',    N'/api/v1/reconciliation/dashboard/records',            890,  112,98.90,  0.80, 0.30, 2.45),
        (N'POST',   N'/api/v1/reconciliation/dashboard/generate',           24,   950,95.80,  2.50, 1.70, 0.38),

        -- Reconciliation: Raw Master
        (N'GET',    N'/api/v1/reconciliation/raw-master',                   210,  48, 99.50,  0.40, 0.10, 0.28),
        (N'GET',    N'/api/v1/reconciliation/raw-master/metrics',           240,  42, 99.60,  0.40, 0.00, 0.18),
        (N'GET',    N'/api/v1/reconciliation/raw-master/records',           460,  94, 99.10,  0.70, 0.20, 1.65),
        (N'POST',   N'/api/v1/reconciliation/raw-master/upload',            14,   1250,94.50, 3.50, 2.00, 4.20),
        (N'GET',    N'/api/v1/reconciliation/raw-master/template',          32,   65, 99.80,  0.20, 0.00, 0.95),

        -- Reconciliation: Raw S&D
        (N'GET',    N'/api/v1/reconciliation/raw-snd',                      260,  52, 99.40,  0.50, 0.10, 0.32),
        (N'GET',    N'/api/v1/reconciliation/raw-snd/metrics',              280,  44, 99.50,  0.40, 0.10, 0.22),
        (N'GET',    N'/api/v1/reconciliation/raw-snd/records',              520,  105,99.00,  0.80, 0.20, 1.92),
        (N'POST',   N'/api/v1/reconciliation/raw-snd/upload',               18,   1180,95.20, 3.10, 1.70, 3.85),
        (N'GET',    N'/api/v1/reconciliation/raw-snd/template',             28,   58, 99.80,  0.20, 0.00, 0.45),

        -- Reconciliation: Raw zH
        (N'GET',    N'/api/v1/reconciliation/raw-zh',                       250,  50, 99.40,  0.50, 0.10, 0.30),
        (N'GET',    N'/api/v1/reconciliation/raw-zh/metrics',               270,  42, 99.50,  0.40, 0.10, 0.20),
        (N'GET',    N'/api/v1/reconciliation/raw-zh/records',               510,  98, 99.10,  0.70, 0.20, 1.88),
        (N'POST',   N'/api/v1/reconciliation/raw-zh/upload',                16,   1120,95.40, 3.00, 1.60, 3.60),
        (N'GET',    N'/api/v1/reconciliation/raw-zh/template',              26,   54, 99.80,  0.20, 0.00, 0.42),

        -- Reconciliation: Audit Logs
        (N'GET',    N'/api/v1/reconciliation/logs',                         195,  38, 99.60,  0.40, 0.00, 0.26),
        (N'GET',    N'/api/v1/reconciliation/logs/{id}',                    85,   24, 99.50,  0.50, 0.00, 0.08),
        (N'DELETE', N'/api/v1/reconciliation/logs/{id}',                    6,    36, 99.00,  1.00, 0.00, 0.01),
        (N'POST',   N'/api/v1/reconciliation/logs/{id}/restore',            3,    38, 99.00,  1.00, 0.00, 0.01)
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
