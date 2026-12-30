-- =============================================================================
-- SQL Server (sqlsrv) Seed — SDN Application List (Re-develop Portal & DB)
-- Source: MASTER RAW DATA/ETL PROJECT/SDN_Application_List(Re-develop Portal & db).csv
-- Target Database: db_sdn_workspace (connection: db_workspace)
-- Total Records: 83 projects (Idempotent MERGE by code SDN-APP-001..083)
-- =============================================================================

MERGE dbo.workspace_projects AS target
USING (VALUES
    (N'SDN-APP-001', N'GT Tracking', NULL, N'PIC DEV: Rifky & Shandy | Target Dev: W1 Feb 27 | Sequence: 2 | Dev Status (CSV): pipeline | Ref Requirement: https://sinarmasdn.sharepoint.com/:w:/s/it/cQpmDeUFOv1yS5nkQlxVOqEiEgUD79HT3XrAzEF2zV5GwyVccQ', N'Web Portal', N'badge-ecommerce', N'fa-solid fa-globe', N'todo', 0, N'Medium', 4, N'Operational Cabang (SPV, BM, AR Admin), Commercial HO, Claim HO', N'Lia', N'Menggunakan worksheet manual yang sedang disiapkan oleh tim OPEX.', N'Redevelopment', N'Not Available', CAST(N'2027-02-05' AS DATE)),
    (N'SDN-APP-002', N'Forecast', NULL, N'PIC DEV: William | Target Dev: W1 Feb 27 | Sequence: 3 | Dev Status (CSV): pipeline | Ref Requirement: https://sinarmasdn.sharepoint.com/:w:/s/it/cQoK50WL9RDMSoKHqFfRtE4mEgUDVo5IYoUeMmlcMGwjD5vsVg', N'Web Portal', N'badge-ecommerce', N'fa-solid fa-globe', N'todo', 0, N'Normal', NULL, N'Operational Cabang (BM, BLC), DSP', N'Fliq', N'Menggunakan manual worksheet. Untuk data histroy bisa menggunakan data export forecasting yang sudah di download oleh user.', N'Redevelopment', N'Not Available', CAST(N'2027-02-05' AS DATE)),
    (N'SDN-APP-003', N'OCR', NULL, N'Jika diperlukan adanya history data user dapat melakukan upload JSON | PIC DEV: Yoseph | Target Dev: W2 Jan 27 | Sequence: 1 | Dev Status (CSV): In Progress', N'Web Portal', N'badge-ecommerce', N'fa-solid fa-globe', N'in-progress', 50, N'High', NULL, N'AP', N'Suratno', N'Temporary site sudah dapat digunakan oleh user per, 23 Des 26', N'Redevelopment', N'Not Available', CAST(N'2027-01-15' AS DATE)),
    (N'SDN-APP-004', N'Validin', NULL, N'PIC DEV: William | Target Dev: 29 Des 26 | Sequence: 0 | Dev Status (CSV): Done', N'Web Portal', N'badge-ecommerce', N'fa-solid fa-globe', N'completed', 100, N'Urgent', NULL, N'MDM', N'Kresna', NULL, N'Redevelopment', N'Available
(last 22 Des 26)', CAST(N'2026-12-29' AS DATE)),
    (N'SDN-APP-005', N'Ways Of Working', NULL, N'Perlu upload data karyawan. Data akan diprovide oleh Mas Jun (Done) | PIC DEV: Yoseph | Target Dev: 30 Des 26 | Sequence: 0 | Dev Status (CSV): In Progress', N'Web Portal', N'badge-ecommerce', N'fa-solid fa-globe', N'in-progress', 50, N'Urgent', NULL, N'Sales', N'Dariel', NULL, N'Redevelopment', N'Not Available', CAST(N'2026-12-30' AS DATE)),
    (N'SDN-APP-006', N'HRIS (Upload Payroll)', NULL, N'Perlu ada diskusi dengan tim HR, Accounting & IT untuk membahasa workaround upload journal payroll (Done) | PIC DEV: Rifky | Target Dev: W1 Feb 27 | Sequence: 2 | Dev Status (CSV): pipeline', N'Web Portal', N'badge-ecommerce', N'fa-solid fa-globe', N'todo', 0, N'Medium', NULL, N'HR', N'Emilia', N'Jurnal manual yang akan dilakukan oleh Bu Anie (Accounting) , HR yang akan provide data.', N'Redevelopment', N'Not Available', CAST(N'2027-02-05' AS DATE)),
    (N'SDN-APP-007', N'Credit Limit Request', NULL, N'PIC DEV: Rifky | Target Dev: x | Sequence: x | Dev Status (CSV): x', N'Web Portal', N'badge-ecommerce', N'fa-solid fa-globe', N'todo', 0, N'Normal', NULL, N'Operational Cabang (SPV, BM)', N'Hayatul', N'Menggunakan fitur Credit Limit Request Zesthub', N'Menggunakan Fitur Zesthub', NULL, NULL),
    (N'SDN-APP-008', N'Principal Reports (DCR)', NULL, N'30/12/26: Testing by Com Admin | PIC DEV: Rifky | Target Dev: 29 Des 26 | Sequence: 0 | Dev Status (CSV): Testing', N'Web Portal', N'badge-ecommerce', N'fa-solid fa-globe', N'review', 85, N'Urgent', NULL, N'Principal, Commecial', N'Mike', N'Menggunakan report manual yang akan dikirim melalui email oleh tim commercial', N'Redevelopment', N'Available', CAST(N'2026-12-29' AS DATE)),
    (N'SDN-APP-009', N'SIAP', NULL, N'PIC DEV: Irshandy | Target Dev: 31 Des 2026 | Sequence: 0 | Dev Status (CSV): In Progress', N'Web Portal', N'badge-ecommerce', N'fa-solid fa-globe', N'in-progress', 50, N'Urgent', 4, N'HR', N'Gufron', NULL, N'Redevelopment', N'Not Available', CAST(N'2026-12-31' AS DATE)),
    (N'SDN-APP-010', N'Visitor Logbook', N'visit.sdn.id', N'30/12/26: Testing by OPEX
30/12/26: Done. Notify Users | PIC DEV: William | Target Dev: W2 Jan 27 | Sequence: 1 | Dev Status (CSV): Done', N'Web Portal', N'badge-ecommerce', N'fa-solid fa-globe', N'completed', 100, N'High', NULL, N'SDN & External', N'Rakhil', N'Menggunakan manual email (check email Rakhil)', N'Redevelopment', N'Not Available', CAST(N'2027-01-15' AS DATE)),
    (N'SDN-APP-011', N'Employee Master (Sales team)', NULL, N'PIC DEV: Rifky | Target Dev: W2 Jan 27 | Sequence: 1 | Dev Status (CSV): pipeline', N'Web Portal', N'badge-ecommerce', N'fa-solid fa-globe', N'todo', 0, N'High', NULL, N'War Room', N'Dariel', N'Create salesman langsung di Zesthub (Manual Generate Salesman ID Sent by War Room)', N'Redevelopment', N'Not Available', CAST(N'2027-01-15' AS DATE)),
    (N'SDN-APP-012', N'Credit Risk Profiling Tools', NULL, N'Mengikuti timeline project credit profiling Phase 2 | PIC DEV: Rifky | Target Dev: TBD | Sequence: 3', N'Web Portal', N'badge-ecommerce', N'fa-solid fa-globe', N'todo', 0, N'Normal', NULL, N'Credit Risk', N'Hayatul', NULL, N'Redevelopment', N'Not Available', NULL),
    (N'SDN-APP-013', N'Sales Target', NULL, N'PIC DEV: Syafi''i | Target Dev: W3 Jan 27 | Sequence: 2 | Dev Status (CSV): pipeline', N'Web Portal', N'badge-ecommerce', N'fa-solid fa-globe', N'todo', 0, N'Medium', NULL, N'War Room', N'Dariel', NULL, N'Redevelopment', NULL, CAST(N'2027-01-22' AS DATE)),
    (N'SDN-APP-014', N'Ticketing Tools', NULL, N'PIC DEV: Yoseph / Ari | Target Dev: W2 Jan 27 | Sequence: 1 | Dev Status (CSV): pipeline', N'Tools', N'badge-internal', N'fa-solid fa-screwdriver-wrench', N'todo', 0, N'High', NULL, N'CBS', N'Charles / Dwiki', NULL, N'Redevelopment', N'Not Available', CAST(N'2027-01-15' AS DATE)),
    (N'SDN-APP-015', N'Principal interface ULI / JTI
+ Penyesuaian JSON PO, field Note di isi dengan Nomor SO/ Shipment/Invoice', NULL, N'PIC DEV: Rifky | Target Dev: 31 Des 2026 | Sequence: 0 | Dev Status (CSV): In Progress', N'Integration System', N'badge-devops', N'fa-solid fa-plug', N'in-progress', 50, N'Urgent', NULL, N'Finance , Acccounting', N'Frisna', N'ULI: download dari SND kemudian upload langsung ke Zesthub ( Menu: )
JTI: download dari sharepoint kemudian upload langsung ke Zesthub ( Menu: )', N'Redevelopment', N'Not Available', CAST(N'2026-12-31' AS DATE)),
    (N'SDN-APP-016', N'ASW SFA Integration', NULL, N'PIC DEV: William | Target Dev: TBC | Sequence: 1', N'Integration System', N'badge-devops', N'fa-solid fa-plug', N'todo', 0, N'High', NULL, N'Sales, Commercial', N'Agustian', NULL, N'Redevelopment', NULL, NULL),
    (N'SDN-APP-017', N'ASW Report Interface', NULL, N'Setelah data ZRDBill, Master Data Zesthub sudah ada di database yang baru. | PIC DEV: Rifky | Sequence: 1', N'Integration System', N'badge-devops', N'fa-solid fa-plug', N'todo', 0, N'High', NULL, N'Sales, Commercial', N'Agustian', NULL, N'Redevelopment', NULL, NULL),
    (N'SDN-APP-018', N'Mst Branch (Zesthub)', NULL, N'PIC DEV: Yoseph', N'Get Data', N'badge-devops', N'fa-solid fa-database', N'todo', 0, N'Normal', NULL, N'ALL', N'Dariel', NULL, N'Redevelopment', NULL, NULL),
    (N'SDN-APP-019', N'Mst customer Ship to (Zesthub)', NULL, N'PIC DEV: Yoseph', N'Get Data', N'badge-devops', N'fa-solid fa-database', N'todo', 0, N'Normal', NULL, N'ALL', N'Dariel', NULL, N'Redevelopment', NULL, NULL),
    (N'SDN-APP-020', N'Mst customer sold to (Zesthub)', NULL, N'PIC DEV: Yoseph', N'Get Data', N'badge-devops', N'fa-solid fa-database', N'todo', 0, N'Normal', NULL, N'ALL', N'Dariel', NULL, N'Redevelopment', NULL, NULL),
    (N'SDN-APP-021', N'Mst product (Zesthub)', NULL, N'PIC DEV: Yoseph', N'Get Data', N'badge-devops', N'fa-solid fa-database', N'todo', 0, N'Normal', NULL, N'ALL', N'Dariel', NULL, N'Redevelopment', NULL, NULL),
    (N'SDN-APP-022', N'Mst product conversion (Zesthub)', NULL, N'PIC DEV: Yoseph', N'Get Data', N'badge-devops', N'fa-solid fa-database', N'todo', 0, N'Normal', NULL, N'ALL', N'Dariel', NULL, N'Redevelopment', NULL, NULL),
    (N'SDN-APP-023', N'Mst_principal (Zesthub)', NULL, N'PIC DEV: Yoseph', N'Get Data', N'badge-devops', N'fa-solid fa-database', N'todo', 0, N'Normal', NULL, N'ALL', N'Dariel', NULL, N'Redevelopment', NULL, NULL),
    (N'SDN-APP-024', N'Report Customer Visit (Zesthub)', NULL, N'PIC DEV: Yoseph', N'Get Data', N'badge-devops', N'fa-solid fa-database', N'todo', 0, N'Normal', NULL, N'ALL', N'Dariel', NULL, N'Redevelopment', NULL, NULL),
    (N'SDN-APP-025', N'ZH ZDR Bill Order (Zesthub)', NULL, N'PIC DEV: Yoseph', N'Get Data', N'badge-devops', N'fa-solid fa-database', N'todo', 0, N'Normal', NULL, N'ALL', N'Dariel', NULL, N'Redevelopment', NULL, NULL),
    (N'SDN-APP-026', N'ZH ZDR Billing (Zesthub)', NULL, N'PIC DEV: Yoseph', N'Get Data', N'badge-devops', N'fa-solid fa-database', N'todo', 0, N'Normal', NULL, N'ALL', N'Dariel', NULL, N'Redevelopment', NULL, NULL),
    (N'SDN-APP-027', N'ZH ZDR Sales (Zesthub)', NULL, N'PIC DEV: Yoseph', N'Get Data', N'badge-devops', N'fa-solid fa-database', N'todo', 0, N'Normal', NULL, N'ALL', N'Dariel', NULL, N'Redevelopment', NULL, NULL),
    (N'SDN-APP-028', N'Billing Target New (Webportal)', NULL, N'PIC DEV: Yoseph', N'Get Data', N'badge-devops', N'fa-solid fa-database', N'todo', 0, N'Normal', NULL, N'ALL', N'Dariel', NULL, N'Redevelopment', NULL, NULL),
    (N'SDN-APP-029', N'Dim Date (Webportal)', NULL, N'PIC DEV: Yoseph', N'Get Data', N'badge-devops', N'fa-solid fa-database', N'todo', 0, N'Normal', NULL, N'ALL', N'Dariel', NULL, N'Redevelopment', NULL, NULL),
    (N'SDN-APP-030', N'Fact Sales ULI (Webportal)', NULL, N'PIC DEV: Yoseph', N'Get Data', N'badge-devops', N'fa-solid fa-database', N'todo', 0, N'Normal', NULL, N'ALL', N'Dariel', NULL, N'Redevelopment', NULL, NULL),
    (N'SDN-APP-031', N'Mst_employee (Webportal)', NULL, N'PIC DEV: Yoseph', N'Get Data', N'badge-devops', N'fa-solid fa-database', N'todo', 0, N'Normal', NULL, N'ALL', N'Dariel', NULL, N'Redevelopment', NULL, NULL),
    (N'SDN-APP-032', N'PJP Route (Webportal)', NULL, N'PIC DEV: Yoseph', N'Get Data', N'badge-devops', N'fa-solid fa-database', N'todo', 0, N'Normal', NULL, N'ALL', N'Dariel', NULL, N'Redevelopment', NULL, NULL),
    (N'SDN-APP-033', N'PJP Route Assignment (Webportal)', NULL, N'PIC DEV: Yoseph', N'Get Data', N'badge-devops', N'fa-solid fa-database', N'todo', 0, N'Normal', NULL, N'ALL', N'Dariel', NULL, N'Redevelopment', NULL, NULL),
    (N'SDN-APP-034', N'Mst Target salesman (portal sdn)', NULL, N'PIC DEV: Yoseph', N'Get Data', N'badge-devops', N'fa-solid fa-database', N'todo', 0, N'Normal', NULL, N'ALL', N'Dariel', NULL, N'Redevelopment', NULL, NULL),
    (N'SDN-APP-035', N'PBT Summary (portal sdn)', NULL, N'PIC DEV: Yoseph', N'Get Data', N'badge-devops', N'fa-solid fa-database', N'todo', 0, N'Normal', NULL, N'ALL', N'Dariel', NULL, N'Redevelopment', NULL, NULL),
    (N'SDN-APP-036', N'JTI LDO (FTP)', NULL, N'PIC DEV: Yoseph', N'Get Data', N'badge-devops', N'fa-solid fa-database', N'todo', 0, N'Normal', NULL, N'ALL', N'Dariel', NULL, N'Redevelopment', NULL, NULL),
    (N'SDN-APP-037', N'JTI Product (Dump Data)', NULL, N'PIC DEV: Yoseph', N'Get Data', N'badge-devops', N'fa-solid fa-database', N'todo', 0, N'Normal', NULL, N'ALL', N'Dariel', NULL, N'Redevelopment', NULL, NULL),
    (N'SDN-APP-038', N'Target Budget Midline (Dump Data)', NULL, N'PIC DEV: Yoseph', N'Get Data', N'badge-devops', N'fa-solid fa-database', N'todo', 0, N'Normal', NULL, N'ALL', N'Dariel', NULL, N'Redevelopment', NULL, NULL),
    (N'SDN-APP-039', N'Target Budget Topline (Dump Data)', NULL, N'PIC DEV: Yoseph', N'Get Data', N'badge-devops', N'fa-solid fa-database', N'todo', 0, N'Normal', NULL, N'ALL', N'Dariel', NULL, N'Redevelopment', NULL, NULL),
    (N'SDN-APP-040', N'Fact Sales Business ()', NULL, N'PIC DEV: Yoseph', N'Get Data', N'badge-devops', N'fa-solid fa-database', N'todo', 0, N'Normal', NULL, N'ALL', N'Dariel', NULL, N'Redevelopment', NULL, NULL),
    (N'SDN-APP-041', N'PBT', NULL, N'PIC DEV: Yoseph | Target Dev: W1 Feb 27 | Sequence: 2', N'Dashboard', N'badge-corporate', N'fa-solid fa-chart-line', N'todo', 0, N'Medium', NULL, N'ALL', N'Nabil', NULL, N'Redevelopment', NULL, CAST(N'2027-02-05' AS DATE)),
    (N'SDN-APP-042', N'Sales Return', NULL, N'PIC DEV: William | Sequence: 2', N'Dashboard', N'badge-corporate', N'fa-solid fa-chart-line', N'todo', 0, N'Medium', NULL, N'Logistic', N'Agus Lauw', NULL, N'Redevelopment', NULL, NULL),
    (N'SDN-APP-043', N'POD Return', NULL, N'PIC DEV: William | Sequence: 2', N'Dashboard', N'badge-corporate', N'fa-solid fa-chart-line', N'todo', 0, N'Medium', NULL, N'Logistic', N'Agus Lauw', NULL, N'Redevelopment', NULL, NULL),
    (N'SDN-APP-044', N'Collection', NULL, N'PIC DEV: William | Sequence: 1', N'Dashboard', N'badge-corporate', N'fa-solid fa-chart-line', N'todo', 0, N'High', NULL, N'Finance Cabang', N'Ulil', NULL, N'Redevelopment', NULL, NULL),
    (N'SDN-APP-045', N'Employee Activity (Salesman & Driver)', NULL, N'PIC DEV: Yoseph | Sequence: 2', N'Dashboard', N'badge-corporate', N'fa-solid fa-chart-line', N'todo', 0, N'Medium', NULL, N'Sales & Logistic', N'Dariel / Agus Lauw', NULL, N'Redevelopment', NULL, NULL),
    (N'SDN-APP-046', N'Sales Performance', NULL, N'PIC DEV: Yoseph | Sequence: 2', N'Dashboard', N'badge-corporate', N'fa-solid fa-chart-line', N'todo', 0, N'Medium', NULL, N'Sales', N'Dariel', NULL, N'Redevelopment', NULL, NULL),
    (N'SDN-APP-047', N'Driver Activity', NULL, N'PIC DEV: Yoseph | Sequence: 2', N'Dashboard', N'badge-corporate', N'fa-solid fa-chart-line', N'todo', 0, N'Medium', NULL, N'Logistic', N'Agus Lauw', NULL, N'Redevelopment', NULL, NULL),
    (N'SDN-APP-048', N'Vehicle Monitoring', NULL, N'PIC DEV: Yoseph | Sequence: 2', N'Dashboard', N'badge-corporate', N'fa-solid fa-chart-line', N'todo', 0, N'Medium', NULL, N'Logistic', N'Agus Lauw', NULL, N'Redevelopment', NULL, NULL),
    (N'SDN-APP-049', N'CBS Ph1', NULL, N'PIC DEV: William | Sequence: 2', N'Dashboard', N'badge-corporate', N'fa-solid fa-chart-line', N'todo', 0, N'Medium', NULL, N'Finance, CBS', N'Charles / Dwiki', NULL, N'Redevelopment', NULL, NULL),
    (N'SDN-APP-050', N'NOO Archieve (FOTO KTP, NPWP, Outlet, Faktur Kompetitor)', NULL, N'PIC DEV: Rifky | Sequence: x', N'Report', N'badge-corporate', N'fa-solid fa-file-lines', N'todo', 0, N'Normal', NULL, N'Sales', N'Dariel', NULL, N'x', N'Not Available', NULL),
    (N'SDN-APP-051', N'History Report Billing (SAP)', NULL, N'PIC DEV: Rifky | Sequence: x', N'Report', N'badge-corporate', N'fa-solid fa-file-lines', N'todo', 0, N'Normal', NULL, N'Sales', N'Dariel', NULL, N'x', N'Not Available', NULL),
    (N'SDN-APP-052', N'History Report Billing (Zesthub)', NULL, N'PIC DEV: Rifky | Sequence: 3', N'Report', N'badge-corporate', N'fa-solid fa-file-lines', N'todo', 0, N'Normal', NULL, N'Sales', N'Dariel', N'Tarik ulang dari report robotic Zesthub', N'Redevelopment', N'Available', NULL),
    (N'SDN-APP-053', N'History Report Sales (MIX & Non-Mix)', NULL, N'PIC DEV: Rifky | Sequence: 3', N'Report', N'badge-corporate', N'fa-solid fa-file-lines', N'todo', 0, N'Normal', NULL, N'Sales', N'Dariel', N'Tarik ulang dari report robotic Zesthub', N'Redevelopment', N'Available', NULL),
    (N'SDN-APP-054', N'Data PJP Salesman Mix', NULL, N'PIC DEV: Rifky | Sequence: 3', N'Report', N'badge-corporate', N'fa-solid fa-file-lines', N'todo', 0, N'Normal', NULL, N'Sales', N'Dariel', N'Upload manual', N'Redevelopment', NULL, NULL),
    (N'SDN-APP-055', N'Report Customer Visit Mix', NULL, N'PIC DEV: Rifky | Sequence: 3', N'Report', N'badge-corporate', N'fa-solid fa-file-lines', N'todo', 0, N'Normal', NULL, N'Sales', N'Dariel', N'Tarik ulang dari report robotic Zesthub', N'Redevelopment', NULL, NULL),
    (N'SDN-APP-056', N'Report CIT', NULL, N'PIC DEV: Rifky | Sequence: 1', N'Report', N'badge-corporate', N'fa-solid fa-file-lines', N'todo', 0, N'High', NULL, N'Finance Cabang', N'Ulil', N'Stream ulang data dari Zesthub', N'Redevelopment', NULL, NULL),
    (N'SDN-APP-057', N'Report COH', NULL, N'PIC DEV: Rifky | Sequence: 1', N'Report', N'badge-corporate', N'fa-solid fa-file-lines', N'todo', 0, N'High', NULL, N'Finance Cabang', N'Ulil', N'Stream ulang data dari Zesthub', N'Redevelopment', NULL, NULL),
    (N'SDN-APP-058', N'Download Report JTI', NULL, N'PIC DEV: Rifky | Sequence: 3', N'Report', N'badge-corporate', N'fa-solid fa-file-lines', N'todo', 0, N'Normal', NULL, N'Finance', N'Frisna', N'Data current month bisa ditarik ulang dari FTP JTI.
Historical tidak bisa ditarik dari FTP, karena ada auto cleanising data di FTP ? Month', N'Redevelopment', NULL, NULL),
    (N'SDN-APP-059', N'Stream SDN - COH', NULL, N'Data history dapat diminta di stream ulang dari Zesthub | PIC DEV: Yoseph | Target Dev: SDN : 30 Dec 26 / ZH: TBC | Sequence: 1 | Dev Status (CSV): In Progress', N'Stream Data', N'badge-devops', N'fa-solid fa-wave-square', N'in-progress', 50, N'High', NULL, N'ALL', N'Theo', NULL, N'Dev SDN : Create db & table
Dev Zesthub : Remaping target server & change db model to PostgreSQL', N'Available', CAST(N'2026-12-30' AS DATE)),
    (N'SDN-APP-060', N'Stream SDN - CIT', NULL, N'Data history dapat diminta di stream ulang dari Zesthub | PIC DEV: Yoseph | Target Dev: SDN : 30 Dec 26 / ZH: TBC | Sequence: 1 | Dev Status (CSV): In Progress', N'Stream Data', N'badge-devops', N'fa-solid fa-wave-square', N'in-progress', 50, N'High', NULL, N'ALL', N'Theo', NULL, N'Dev SDN : Create db & table
Dev Zesthub : Remaping target server & change db model to PostgreSQL', N'Available', CAST(N'2026-12-30' AS DATE)),
    (N'SDN-APP-061', N'Stream SDN - POD', NULL, N'Data history dapat diminta di stream ulang dari Zesthub | PIC DEV: Yoseph | Target Dev: SDN : 30 Dec 26 / ZH: TBC | Sequence: 1 | Dev Status (CSV): In Progress', N'Stream Data', N'badge-devops', N'fa-solid fa-wave-square', N'in-progress', 50, N'High', NULL, N'ALL', N'Theo', NULL, N'Dev SDN : Create db & table
Dev Zesthub : Remaping target server & change db model to PostgreSQL', N'Available', CAST(N'2026-12-30' AS DATE)),
    (N'SDN-APP-062', N'Stream SDN - Shipment', NULL, N'Data history dapat diminta di stream ulang dari Zesthub | PIC DEV: Yoseph | Target Dev: SDN : 30 Dec 26 / ZH: TBC | Sequence: 1 | Dev Status (CSV): In Progress', N'Stream Data', N'badge-devops', N'fa-solid fa-wave-square', N'in-progress', 50, N'High', NULL, N'ALL', N'Theo', NULL, N'Dev SDN : Create db & table
Dev Zesthub : Remaping target server & change db model to PostgreSQL', N'Available', CAST(N'2026-12-30' AS DATE)),
    (N'SDN-APP-063', N'Stream SDN - Sales Return', NULL, N'Data history dapat diminta di stream ulang dari Zesthub | PIC DEV: Yoseph | Target Dev: SDN : 30 Dec 26 / ZH: TBC | Sequence: 1 | Dev Status (CSV): In Progress', N'Stream Data', N'badge-devops', N'fa-solid fa-wave-square', N'in-progress', 50, N'High', NULL, N'ALL', N'Theo', NULL, N'Dev SDN : Create db & table
Dev Zesthub : Remaping target server & change db model to PostgreSQL', N'Available', CAST(N'2026-12-30' AS DATE)),
    (N'SDN-APP-064', N'Stream SDN - GR Sales Return', NULL, N'Data history dapat diminta di stream ulang dari Zesthub | PIC DEV: Yoseph | Target Dev: SDN : 30 Dec 26 / ZH: TBC | Sequence: 1 | Dev Status (CSV): In Progress', N'Stream Data', N'badge-devops', N'fa-solid fa-wave-square', N'in-progress', 50, N'High', NULL, N'ALL', N'Theo', NULL, N'Dev SDN : Create db & table
Dev Zesthub : Remaping target server & change db model to PostgreSQL', N'Available', CAST(N'2026-12-30' AS DATE)),
    (N'SDN-APP-065', N'Stream SDN - GR POD Return', NULL, N'Data history dapat diminta di stream ulang dari Zesthub | PIC DEV: Yoseph | Target Dev: SDN : 30 Dec 26 / ZH: TBC | Sequence: 1 | Dev Status (CSV): In Progress', N'Stream Data', N'badge-devops', N'fa-solid fa-wave-square', N'in-progress', 50, N'High', NULL, N'ALL', N'Theo', NULL, N'Dev SDN : Create db & table
Dev Zesthub : Remaping target server & change db model to PostgreSQL', N'Available', CAST(N'2026-12-30' AS DATE)),
    (N'SDN-APP-066', N'Stream SDN - GR PO Trade', NULL, N'Data history dapat diminta di stream ulang dari Zesthub | PIC DEV: Yoseph | Target Dev: SDN : 30 Dec 26 / ZH: TBC | Sequence: 1 | Dev Status (CSV): In Progress', N'Stream Data', N'badge-devops', N'fa-solid fa-wave-square', N'in-progress', 50, N'High', NULL, N'ALL', N'Theo', NULL, N'Dev SDN : Create db & table
Dev Zesthub : Remaping target server & change db model to PostgreSQL', N'Available', CAST(N'2026-12-30' AS DATE)),
    (N'SDN-APP-067', N'Stream SDN - GR STO', NULL, N'Data history dapat diminta di stream ulang dari Zesthub | PIC DEV: Yoseph | Target Dev: SDN : 30 Dec 26 / ZH: TBC | Sequence: 1 | Dev Status (CSV): In Progress', N'Stream Data', N'badge-devops', N'fa-solid fa-wave-square', N'in-progress', 50, N'High', NULL, N'ALL', N'Theo', NULL, N'Dev SDN : Create db & table
Dev Zesthub : Remaping target server & change db model to PostgreSQL', N'Available', CAST(N'2026-12-30' AS DATE)),
    (N'SDN-APP-068', N'Stream SDN - Order Status', NULL, N'Data history dapat diminta di stream ulang dari Zesthub | PIC DEV: Yoseph | Target Dev: SDN : 30 Dec 26 / ZH: TBC | Sequence: 1 | Dev Status (CSV): In Progress', N'Stream Data', N'badge-devops', N'fa-solid fa-wave-square', N'in-progress', 50, N'High', NULL, N'ALL', N'Theo', NULL, N'Dev SDN : Create db & table
Dev Zesthub : Remaping target server & change db model to PostgreSQL', N'Available', CAST(N'2026-12-30' AS DATE)),
    (N'SDN-APP-069', N'Stream SDN - Sales Order', NULL, N'Data history dapat diminta di stream ulang dari Zesthub | PIC DEV: Yoseph | Target Dev: SDN : 30 Dec 26 / ZH: TBC | Sequence: 1 | Dev Status (CSV): In Progress', N'Stream Data', N'badge-devops', N'fa-solid fa-wave-square', N'in-progress', 50, N'High', NULL, N'ALL', N'Theo', NULL, N'Dev SDN : Create db & table
Dev Zesthub : Remaping target server & change db model to PostgreSQL', N'Available', CAST(N'2026-12-30' AS DATE)),
    (N'SDN-APP-070', N'Stream SDN - Billing', NULL, N'Data history dapat diminta di stream ulang dari Zesthub | PIC DEV: Yoseph | Target Dev: SDN : 30 Dec 26 / ZH: TBC | Sequence: 1 | Dev Status (CSV): In Progress', N'Stream Data', N'badge-devops', N'fa-solid fa-wave-square', N'in-progress', 50, N'High', NULL, N'ALL', N'Theo', NULL, N'Dev SDN : Create db & table
Dev Zesthub : Remaping target server & change db model to PostgreSQL', N'Available', CAST(N'2026-12-30' AS DATE)),
    (N'SDN-APP-071', N'Stream SDN - Billing Reversal', NULL, N'Data history dapat diminta di stream ulang dari Zesthub | PIC DEV: Yoseph | Target Dev: SDN : 30 Dec 26 / ZH: TBC | Sequence: 1 | Dev Status (CSV): In Progress', N'Stream Data', N'badge-devops', N'fa-solid fa-wave-square', N'in-progress', 50, N'High', NULL, N'ALL', N'Theo', NULL, N'Dev SDN : Create db & table
Dev Zesthub : Remaping target server & change db model to PostgreSQL', N'Available', CAST(N'2026-12-30' AS DATE)),
    (N'SDN-APP-072', N'Stream SDN - Billing Non Mix', NULL, N'Data history dapat diminta di stream ulang dari Zesthub | PIC DEV: Yoseph | Target Dev: SDN : 30 Dec 26 / ZH: TBC | Sequence: 1 | Dev Status (CSV): In Progress', N'Stream Data', N'badge-devops', N'fa-solid fa-wave-square', N'in-progress', 50, N'High', NULL, N'ALL', N'Theo', NULL, N'Dev SDN : Create db & table
Dev Zesthub : Remaping target server & change db model to PostgreSQL', N'Available', CAST(N'2026-12-30' AS DATE)),
    (N'SDN-APP-073', N'Stream SDN - Billing Rev Non Mix', NULL, N'Data history dapat diminta di stream ulang dari Zesthub | PIC DEV: Yoseph | Target Dev: SDN : 30 Dec 26 / ZH: TBC | Sequence: 1 | Dev Status (CSV): In Progress', N'Stream Data', N'badge-devops', N'fa-solid fa-wave-square', N'in-progress', 50, N'High', NULL, N'ALL', N'Theo', NULL, N'Dev SDN : Create db & table
Dev Zesthub : Remaping target server & change db model to PostgreSQL', N'Available', CAST(N'2026-12-30' AS DATE)),
    (N'SDN-APP-074', N'Stream SDN - Credit Note', NULL, N'Data history dapat diminta di stream ulang dari Zesthub | PIC DEV: Yoseph | Target Dev: SDN : 30 Dec 26 / ZH: TBC | Sequence: 1 | Dev Status (CSV): In Progress', N'Stream Data', N'badge-devops', N'fa-solid fa-wave-square', N'in-progress', 50, N'High', NULL, N'ALL', N'Theo', NULL, N'Dev SDN : Create db & table
Dev Zesthub : Remaping target server & change db model to PostgreSQL', N'Available', CAST(N'2026-12-30' AS DATE)),
    (N'SDN-APP-075', N'Stream SDN - Credit Note Reversal', NULL, N'Data history dapat diminta di stream ulang dari Zesthub | PIC DEV: Yoseph | Target Dev: SDN : 30 Dec 26 / ZH: TBC | Sequence: 1 | Dev Status (CSV): In Progress', N'Stream Data', N'badge-devops', N'fa-solid fa-wave-square', N'in-progress', 50, N'High', NULL, N'ALL', N'Theo', NULL, N'Dev SDN : Create db & table
Dev Zesthub : Remaping target server & change db model to PostgreSQL', N'Available', CAST(N'2026-12-30' AS DATE)),
    (N'SDN-APP-076', N'Stream SDN - Credit Note Non Mix', NULL, N'Data history dapat diminta di stream ulang dari Zesthub | PIC DEV: Yoseph | Target Dev: SDN : 30 Dec 26 / ZH: TBC | Sequence: 1 | Dev Status (CSV): In Progress', N'Stream Data', N'badge-devops', N'fa-solid fa-wave-square', N'in-progress', 50, N'High', NULL, N'ALL', N'Theo', NULL, N'Dev SDN : Create db & table
Dev Zesthub : Remaping target server & change db model to PostgreSQL', N'Available', CAST(N'2026-12-30' AS DATE)),
    (N'SDN-APP-077', N'Stream SDN - Credit Note Reversal Non Mix', NULL, N'Data history dapat diminta di stream ulang dari Zesthub | PIC DEV: Yoseph | Target Dev: SDN : 30 Dec 26 / ZH: TBC | Sequence: 1 | Dev Status (CSV): In Progress', N'Stream Data', N'badge-devops', N'fa-solid fa-wave-square', N'in-progress', 50, N'High', NULL, N'ALL', N'Theo', NULL, N'Dev SDN : Create db & table
Dev Zesthub : Remaping target server & change db model to PostgreSQL', N'Available', CAST(N'2026-12-30' AS DATE)),
    (N'SDN-APP-078', N'DCR-SoDoGiBill', NULL, N'Data history dapat diminta di stream ulang dari Zesthub | PIC DEV: Yoseph | Target Dev: SDN : 30 Dec 26 / ZH: TBC | Sequence: 1 | Dev Status (CSV): In Progress', N'Stream Data', N'badge-devops', N'fa-solid fa-wave-square', N'in-progress', 50, N'High', NULL, N'ALL', N'Theo', NULL, N'Dev SDN : Create db & table
Dev Zesthub : Remaping target server & change db model to PostgreSQL', N'Available', CAST(N'2026-12-30' AS DATE)),
    (N'SDN-APP-079', N'DCR-BillOrder', NULL, N'Data history dapat diminta di stream ulang dari Zesthub | PIC DEV: Yoseph | Target Dev: SDN : 30 Dec 26 / ZH: TBC | Sequence: 1 | Dev Status (CSV): In Progress', N'Stream Data', N'badge-devops', N'fa-solid fa-wave-square', N'in-progress', 50, N'High', NULL, N'ALL', N'Theo', NULL, N'Dev SDN : Create db & table
Dev Zesthub : Remaping target server & change db model to PostgreSQL', N'Available', CAST(N'2026-12-30' AS DATE)),
    (N'SDN-APP-080', N'DCR-StockBalance', NULL, N'Data history dapat diminta di stream ulang dari Zesthub | PIC DEV: Yoseph | Target Dev: SDN : 30 Dec 26 / ZH: TBC | Sequence: 1 | Dev Status (CSV): In Progress', N'Stream Data', N'badge-devops', N'fa-solid fa-wave-square', N'in-progress', 50, N'High', NULL, N'ALL', N'Theo', NULL, N'Dev SDN : Create db & table
Dev Zesthub : Remaping target server & change db model to PostgreSQL', N'Available', CAST(N'2026-12-30' AS DATE)),
    (N'SDN-APP-081', N'DCR-SLAReport', NULL, N'Data history dapat diminta di stream ulang dari Zesthub | PIC DEV: Yoseph | Target Dev: SDN : 30 Dec 26 / ZH: TBC | Sequence: 1 | Dev Status (CSV): In Progress', N'Stream Data', N'badge-devops', N'fa-solid fa-wave-square', N'in-progress', 50, N'High', NULL, N'ALL', N'Theo', NULL, N'Dev SDN : Create db & table
Dev Zesthub : Remaping target server & change db model to PostgreSQL', N'Available', CAST(N'2026-12-30' AS DATE)),
    (N'SDN-APP-082', N'DCR-NearExpired', NULL, N'Data history dapat diminta di stream ulang dari Zesthub | PIC DEV: Yoseph | Target Dev: SDN : 30 Dec 26 / ZH: TBC | Sequence: 1 | Dev Status (CSV): In Progress', N'Stream Data', N'badge-devops', N'fa-solid fa-wave-square', N'in-progress', 50, N'High', NULL, N'ALL', N'Theo', NULL, N'Dev SDN : Create db & table
Dev Zesthub : Remaping target server & change db model to PostgreSQL', N'Available', CAST(N'2026-12-30' AS DATE)),
    (N'SDN-APP-083', N'DCR-SalesAcievement', NULL, N'Data history dapat diminta di stream ulang dari Zesthub | PIC DEV: Yoseph | Target Dev: SDN : 30 Dec 26 / ZH: TBC | Sequence: 1 | Dev Status (CSV): In Progress', N'Stream Data', N'badge-devops', N'fa-solid fa-wave-square', N'in-progress', 50, N'High', NULL, N'ALL', N'Theo', NULL, N'Dev SDN : Create db & table
Dev Zesthub : Remaping target server & change db model to PostgreSQL', N'Available', CAST(N'2026-12-30' AS DATE))
) AS src (code, title, domain, description, category, badge_class, icon, status, progress, priority, lead_user_id, affected_team, pic_user, workaround, action_plan, historical_data, due_date)
ON target.code = src.code
WHEN MATCHED THEN UPDATE SET
    title           = src.title,
    domain          = src.domain,
    description     = src.description,
    category        = src.category,
    badge_class     = src.badge_class,
    icon            = src.icon,
    status          = src.status,
    progress        = src.progress,
    priority        = src.priority,
    lead_user_id    = COALESCE(src.lead_user_id, target.lead_user_id),
    affected_team   = src.affected_team,
    pic_user        = src.pic_user,
    workaround      = src.workaround,
    action_plan     = src.action_plan,
    historical_data = src.historical_data,
    due_date        = src.due_date,
    deleted_at      = NULL,
    updated_at      = GETDATE()
WHEN NOT MATCHED THEN INSERT (
    code, title, domain, description, category, badge_class, icon,
    status, progress, priority, lead_user_id,
    affected_team, pic_user, workaround, action_plan, historical_data,
    due_date, created_at, updated_at
) VALUES (
    src.code, src.title, src.domain, src.description, src.category, src.badge_class, src.icon,
    src.status, src.progress, src.priority, src.lead_user_id,
    src.affected_team, src.pic_user, src.workaround, src.action_plan, src.historical_data,
    src.due_date, GETDATE(), GETDATE()
);
GO
