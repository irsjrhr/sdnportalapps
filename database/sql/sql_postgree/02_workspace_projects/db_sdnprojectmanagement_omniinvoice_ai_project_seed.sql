-- ============================================================================
-- PostgreSQL (pgsql) Seed — Project, Tasks & Documentation: OmniInvoice AI
-- Database: db_sdnprojectmanagement
-- CATATAN : Hanya file skrip seed (TIDAK dieksekusi otomatis ke server prod).
-- ============================================================================

DO $$
DECLARE
    v_now TIMESTAMP(0) := CURRENT_TIMESTAMP;
    v_defaultUserId BIGINT := (SELECT id FROM public.users ORDER BY id ASC LIMIT 1);
BEGIN


-- ============================================================================
-- 1. Seed Project: OmniInvoice AI (public.workspace_projects)
-- ============================================================================
IF NOT EXISTS (SELECT 1 FROM public.workspace_projects WHERE code = 'PRJ-OMNI') THEN
    INSERT INTO public.workspace_projects (
        code,
        title,
        domain,
        description,
        category,
        badge_class,
        icon,
        status,
        progress,
        priority,
        lead_user_id,
        start_date,
        due_date,
        created_at,
        updated_at
    )
    VALUES ('PRJ-OMNI', 'OmniInvoice AI', 'omniinvoice.sdn.internal', 'Intelligent Omnichannel Invoice Processing powered by QwenWork & Qwen multimodal AI untuk otomasi pengumpulan invoice (Email, SFTP, Customer Portal), OCR, ekstraksi data keuangan, validasi otomatis, dan Human Review tim Finance.', 'AI & Finance Automation', 'badge-ecommerce', 'fa-solid fa-file-invoice-dollar', 'in-progress', 20, 'High', v_defaultUserId, '2026-12-16'::DATE, '2027-03-31'::DATE, v_now, v_now);
END IF;
END $$;

DO $$
DECLARE
    v_now2 TIMESTAMP(0) := CURRENT_TIMESTAMP;
    v_userId BIGINT := (SELECT id FROM public.users ORDER BY id ASC LIMIT 1);
    v_projectId BIGINT;
    v_pmRoleId BIGINT;
BEGIN


v_projectId := (SELECT id FROM public.workspace_projects WHERE code = 'PRJ-OMNI');
v_pmRoleId := (SELECT id FROM public.workspace_project_roles WHERE LOWER(name) = 'project manager' ORDER BY id ASC);
-- ============================================================================
-- 2. Seed Project Role Assignment (public.workspace_project_model_has_role)
-- ============================================================================
IF to_regclass('public.workspace_project_model_has_role') IS NOT NULL
   AND v_projectId IS NOT NULL AND v_userId IS NOT NULL AND v_pmRoleId IS NOT NULL
   AND NOT EXISTS (
       SELECT 1 FROM public.workspace_project_model_has_role
       WHERE project_id = v_projectId AND model_id = v_userId AND model_type = 'App\Models\User'
   ) THEN
    INSERT INTO public.workspace_project_model_has_role (
        project_role_id, project_id, model_type, model_id, availability_status, created_at, updated_at
    )
    VALUES (v_pmRoleId, v_projectId, 'App\Models\User', v_userId, 'online', v_now2, v_now2);
END IF;
END $$;

DO $$
DECLARE
    v_now3 TIMESTAMP(0) := CURRENT_TIMESTAMP;
    v_taskUserId BIGINT := (SELECT id FROM public.users ORDER BY id ASC LIMIT 1);
    v_omniProjectId BIGINT;
BEGIN
-- 3. Seed Tasks OmniInvoice AI (public.workspace_project_tasks)
-- ============================================================================


v_omniProjectId := (SELECT id FROM public.workspace_projects WHERE code = 'PRJ-OMNI');
IF v_omniProjectId IS NOT NULL THEN
    INSERT INTO public.workspace_project_tasks (
        project_id,
        task_code,
        title,
        description,
        status,
        priority,
        assignee_id,
        estimate_hours,
        due_date,
        progress,
        sort_order,
        created_at,
        updated_at
    )
    SELECT
        v_omniProjectId, t.task_code, t.title, t.description, t.status, t.priority, v_taskUserId, t.estimate_hours, t.due_date, t.progress, t.sort_order, v_now3, v_now3
    FROM (VALUES
        ('OMNI-101', 'Penyusunan BRD, PRD & Arsitektur OmniInvoice AI',
            'Finalisasi ruang lingkup bisnis, workflow 5 tahap (Collection, OCR, Extraction, Validation, Human Review), serta kontrak integrasi QwenWork.',
            'completed', 'High', 16.0, '2026-12-23'::DATE, 100, 1),
        ('OMNI-102', 'Omnichannel Collector: Email Connector (IMAP/Graph API)',
            'Implementasi polling & webhook email untuk mengambil lampiran invoice (PDF/image/ZIP), deduplikasi message-id, dan arsip raw file.',
            'in-progress', 'Urgent', 24.0, '2027-01-08'::DATE, 55, 2),
        ('OMNI-103', 'Omnichannel Collector: SFTP & Customer Portal Ingestion',
            'Scheduler SFTP pull serta endpoint upload/webhook dari Customer Portal dengan checksum SHA-256 untuk mencegah file duplikat.',
            'in-progress', 'High', 20.0, '2027-01-12'::DATE, 40, 3),
        ('OMNI-104', 'Integrasi QwenWork & Qwen Multimodal AI OCR Engine',
            'Pipeline pemrosesan dokumen digital PDF dan hasil scan menggunakan QwenWork orchestration dan Qwen multimodal AI untuk pembacaan layout invoice.',
            'todo', 'Urgent', 32.0, '2027-01-30'::DATE, 0, 4),
        ('OMNI-105', 'Intelligent Data Extraction & JSON Normalization',
            'Ekstraksi terstruktur nomor invoice, vendor, tanggal jatuh tempo, line items, quantity, PPN/tax, subtotal, dan total amount beserta confidence score.',
            'todo', 'Urgent', 28.0, '2027-02-14'::DATE, 0, 5),
        ('OMNI-106', 'Automated Validation Engine (Duplicate, Math & Business Rules)',
            'Mesin validasi otomatis untuk field wajib kosong, duplikasi nomor invoice per vendor, selisih kalkulasi (qty x price + tax), dan kecocokan PO/Vendor.',
            'todo', 'High', 24.0, '2027-02-26'::DATE, 0, 6),
        ('OMNI-107', 'Finance Human Review Workbench & Split-Screen Viewer',
            'Antarmuka review tim Finance dengan preview dokumen PDF/gambar berdampingan dengan form hasil ekstraksi, highlight anomali, dan tombol koreksi/approve.',
            'todo', 'High', 32.0, '2027-03-12'::DATE, 0, 7),
        ('OMNI-108', 'ERP / Finance Posting Bridge & Audit Trail',
            'Integrasi hasil invoice yang sudah disetujui ke sistem ERP/FICO beserta pencatatan log model, histori koreksi user, dan status sinkronisasi.',
            'todo', 'Medium', 20.0, '2027-03-22'::DATE, 0, 8),
        ('OMNI-109', 'Monitoring Dashboard, Accuracy Metrics & Alerting',
            'Dashboard KPI volume invoice per channel, OCR confidence rate, exception rate, dan SLA waktu proses validasi Finance.',
            'todo', 'Medium', 16.0, '2027-03-26'::DATE, 0, 9),
        ('OMNI-110', 'UAT Tim Finance & Production Go-Live Readiness',
            'Pengujian end-to-end menggunakan sampel invoice historis dari Email, SFTP, dan Portal bersama tim Finance sebelum rilis produksi.',
            'todo', 'High', 16.0, '2027-03-31'::DATE, 0, 10)
    ) AS t(task_code, title, description, status, priority, estimate_hours, due_date, progress, sort_order)
    WHERE NOT EXISTS (
        SELECT 1 FROM public.workspace_project_tasks existing WHERE existing.task_code = t.task_code
    );
END IF;
END $$;

DO $$
DECLARE
    v_now4 TIMESTAMP(0) := CURRENT_TIMESTAMP;
    v_docUserId BIGINT := (SELECT id FROM public.users ORDER BY id ASC LIMIT 1);
    v_docProjectId BIGINT;
    v_brdHtml TEXT;
    v_prdHtml TEXT;
    v_fsdHtml TEXT;
    v_erdHtml TEXT;
    v_blueprintHtml TEXT;
BEGIN
-- 4. Seed Documentation Lengkap OmniInvoice AI (BRD, PRD, FSD, ERD, Blueprint)
-- ============================================================================


v_docProjectId := (SELECT id FROM public.workspace_projects WHERE code = 'PRJ-OMNI');
IF v_docProjectId IS NOT NULL THEN
v_brdHtml := '<div class="brd-template-document">
        <div class="doc-header">
            <h1>Business Requirements Document (BRD)</h1>
            <p><strong>Project Name:</strong> OmniInvoice AI – Intelligent Omnichannel Invoice Processing</p>
            <p><strong>Document ID:</strong> DOC-OMNI-BRD-001 | <strong>Version:</strong> v1.0.0</p>
        </div>
        <h1>1. Executive Summary &amp; Business Context</h1>
        <p>Tim Finance saat ini menerima invoice dari berbagai kanal (Email, SFTP Server, dan Customer Portal) dan masih melakukan pengumpulan, pembacaan dokumen, ekstraksi data keuangan, serta validasi secara manual. Proses repetitif ini memakan waktu lama dan berisiko tinggi menimbulkan kesalahan input (<em>human error</em>).</p>
        <table>
            <thead><tr><th>ID</th><th>Pain Point Eksisting (As-Is)</th><th>Solusi OmniInvoice AI (To-Be)</th></tr></thead>
            <tbody>
                <tr><td>BP-01</td><td>Pengumpulan invoice tersebar di Email, SFTP, dan Portal secara manual.</td><td><strong>Omnichannel Collection</strong> otomatis menarik invoice terpusat.</td></tr>
                <tr><td>BP-02</td><td>Pembacaan PDF digital &amp; scan serta input line items memakan waktu lama.</td><td><strong>AI-Powered OCR &amp; Intelligent Extraction</strong> berbasis QwenWork &amp; Qwen Multimodal AI.</td></tr>
                <tr><td>BP-03</td><td>Validasi kelengkapan field, duplikasi, dan selisih hitung rawan terlewat.</td><td><strong>Automated Validation</strong> sebelum masuk tahap <strong>Human Review</strong> tim Finance.</td></tr>
            </tbody>
        </table>
        <h1>2. Business Objectives &amp; Expected Impact</h1>
        <ul>
            <li>Mengurangi penanganan invoice manual oleh tim Finance.</li>
            <li>Mempercepat siklus validasi dan persetujuan keuangan.</li>
            <li>Meminimalkan kesalahan entri data melalui deteksi otomatis inkonsistensi dan duplikasi.</li>
            <li>Memfokuskan tim Finance pada peninjauan pengecualian (<em>exception review</em>).</li>
        </ul>
    </div>';v_prdHtml := '<div class="prd-template-document">
        <div class="doc-header">
            <h1>Product Requirements Document (PRD)</h1>
            <p><strong>Product Name:</strong> OmniInvoice AI – Every Invoice. Every Channel. One Intelligent Workflow.</p>
            <p><strong>Document ID:</strong> DOC-OMNI-PRD-001 | <strong>Version:</strong> v1.0.0</p>
        </div>
        <h1>1. Product Workflow (5 Core Capabilities)</h1>
        <table>
            <thead><tr><th>Tahap</th><th>Kapabilitas</th><th>Deskripsi Fungsional Produk</th></tr></thead>
            <tbody>
                <tr><td>1</td><td>Omnichannel Collection</td><td>Mengambil invoice secara otomatis dari Email, SFTP Server, dan Customer Portal ke staging repository.</td></tr>
                <tr><td>2</td><td>AI-Powered OCR</td><td>Membaca dokumen PDF digital, dokumen hasil scan, serta format gambar lainnya menggunakan Qwen Multimodal AI.</td></tr>
                <tr><td>3</td><td>Intelligent Data Extraction</td><td>Mengidentifikasi nomor invoice, vendor, tanggal, line items, quantity, pajak, dan total amount.</td></tr>
                <tr><td>4</td><td>Automated Validation</td><td>Mengecek field wajib kosong, invoice duplikat, selisih kalkulasi matematika, dan konsistensi terhadap master/rekord bisnis.</td></tr>
                <tr><td>5</td><td>Human Review</td><td>Menyajikan hasil ekstraksi dan status validasi ke tim Finance untuk verifikasi dan koreksi sebelum final processing.</td></tr>
            </tbody>
        </table>
        <h1>2. Success Metrics</h1>
        <ul>
            <li>Penurunan waktu pemrosesan rata-rata per invoice dibanding proses manual eksisting.</li>
            <li>Akurasi ekstraksi field kritikal (Nomor Invoice, Vendor, Tanggal, Pajak, Total).</li>
            <li>100% duplikasi dan selisih hitung terdeteksi sebelum final posting.</li>
        </ul>
    </div>';v_fsdHtml := '<div class="fsd-template-document">
        <div class="doc-header">
            <h1>Functional Specification Document (FSD)</h1>
            <p><strong>Module Name:</strong> OmniInvoice AI Processing Engine</p>
            <p><strong>Document ID:</strong> DOC-OMNI-FSD-001 | <strong>Version:</strong> v1.0.0</p>
        </div>
        <h1>1. Pipeline Processing Architecture</h1>
        <div class="ascii-diagram">[Email / SFTP / Portal] --&gt; [Ingestion Queue] --&gt; [QwenWork + Qwen Multimodal OCR] --&gt; [Extraction JSON] --&gt; [Validation Engine] --&gt; [Finance Human Review]</div>
        <h1>2. Validation Rules Specification</h1>
        <table>
            <thead><tr><th>Rule ID</th><th>Jenis Validasi</th><th>Logika Pemeriksaan</th><th>Status Output</th></tr></thead>
            <tbody>
                <tr><td>VAL-01</td><td>Missing Fields</td><td>Cek kelengkapan invoice_no, vendor_code/name, invoice_date, total_amount.</td><td>Needs Review (Warning)</td></tr>
                <tr><td>VAL-02</td><td>Duplicate Invoice</td><td>Cek kombinasi (vendor_id + invoice_no) pada invoice aktif sebelumnya.</td><td>Flagged Duplicate (Blocker)</td></tr>
                <tr><td>VAL-03</td><td>Calculation Discrepancy</td><td>Verifikasi SUM(line_items.amount) + tax == total_amount (sesuai toleransi pembulatan).</td><td>Mismatch Alert</td></tr>
                <tr><td>VAL-04</td><td>Business Record Consistency</td><td>Cocokkan vendor, PO reference, dan mata uang dengan master data ERP.</td><td>Verified / Exception</td></tr>
            </tbody>
        </table>
    </div>';v_erdHtml := '<div class="fsd-template-document">
        <div class="doc-header">
            <h1>Entity Relationship Diagram (ERD) &amp; Data Dictionary</h1>
            <p><strong>Database Scope:</strong> OmniInvoice AI Core Tables</p>
            <p><strong>Document ID:</strong> DOC-OMNI-ERD-001 | <strong>Version:</strong> v1.0.0</p>
        </div>
        <h1>1. Entitas Utama</h1>
        <table>
            <thead><tr><th>Tabel</th><th>Primary Key</th><th>Relasi Utama</th><th>Fungsi</th></tr></thead>
            <tbody>
                <tr><td><code>omni_invoice_sources</code></td><td><code>id</code></td><td>1:N ke <code>omni_invoices</code></td><td>Menyimpan konfigurasi channel Email, SFTP, dan Customer Portal.</td></tr>
                <tr><td><code>omni_invoices</code></td><td><code>id</code></td><td>1:N ke <code>line_items</code>, <code>validations</code>, <code>reviews</code></td><td>Header invoice hasil OCR &amp; ekstraksi QwenWork beserta status workflow.</td></tr>
                <tr><td><code>omni_invoice_items</code></td><td><code>id</code></td><td>N:1 ke <code>omni_invoices</code></td><td>Detail baris barang/jasa, quantity, harga satuan, pajak, dan subtotal.</td></tr>
                <tr><td><code>omni_invoice_validations</code></td><td><code>id</code></td><td>N:1 ke <code>omni_invoices</code></td><td>Hasil pengecekan automated validation (missing field, duplicate, math, consistency).</td></tr>
                <tr><td><code>omni_invoice_reviews</code></td><td><code>id</code></td><td>N:1 ke <code>omni_invoices</code></td><td>Jejak verifikasi, koreksi manual, dan approval tim Finance (Human Review).</td></tr>
            </tbody>
        </table>
    </div>';v_blueprintHtml := '<div class="blueprint-template-document">
        <div class="doc-header">
            <h1>Architecture &amp; System Blueprint</h1>
            <p><strong>Platform:</strong> OmniInvoice AI (QwenWork + Qwen Multimodal AI)</p>
            <p><strong>Document ID:</strong> DOC-OMNI-BLU-001 | <strong>Version:</strong> v1.0.0</p>
        </div>
        <h1>1. High-Level Integration Topology</h1>
        <div class="ascii-diagram">[Email / SFTP / Portal] --&gt; [Ingestion Gateway &amp; Object Storage] --&gt; [QwenWork Orchestrator &amp; Qwen Multimodal AI] --&gt; [Validation Service] --&gt; [Finance Human Review UI] --&gt; [ERP / FICO]</div>
        <h1>2. Komponen Infrastruktur &amp; Keamanan</h1>
        <table>
            <thead><tr><th>Layer</th><th>Komponen</th><th>Peran &amp; Keamanan</th></tr></thead>
            <tbody>
                <tr><td>Collection Layer</td><td>Email Worker, SFTP Poller, Portal Webhook</td><td>Enkripsi TLS/SFTP, deduplikasi file SHA-256, penyimpanan dokumen aman.</td></tr>
                <tr><td>AI Processing Layer</td><td>QwenWork + Qwen Multimodal AI</td><td>OCR PDF/Scan, ekstraksi JSON terstruktur, retry &amp; dead-letter handling.</td></tr>
                <tr><td>Application &amp; Review</td><td>Validation Engine + Finance Review Workbench</td><td>RBAC tim Finance, audit trail setiap koreksi, dan final approval gate.</td></tr>
            </tbody>
        </table>
    </div>';
    -- Insert dokumen jika belum ada
    INSERT INTO public.workspace_documents (
        project_id,
        doc_type,
        doc_code,
        title,
        latest_version,
        status,
        content_json,
        author_id,
        created_at,
        updated_at
    )
    SELECT
        v_docProjectId, dt.id, d.doc_code, d.title, d.latest_version, d.status, d.content_json, v_docUserId, v_now4, v_now4
    FROM (VALUES
        ('brd', 'DOC-OMNI-BRD-001', 'OmniInvoice AI — Business Requirements Document (BRD)', 'v1.0.0', 'Published',
            '{"filename":"BRD_OmniInvoice_AI_v1.0.html","file_path":null,"size_bytes":2450,"size_label":"2.4 KB","content_mode":"cms","notes":"Dokumen kebutuhan bisnis OmniInvoice AI untuk otomasi invoice Finance lintas channel."}'),
        ('prd', 'DOC-OMNI-PRD-001', 'OmniInvoice AI — Product Requirements Document (PRD)', 'v1.0.0', 'Published',
            '{"filename":"PRD_OmniInvoice_AI_v1.0.html","file_path":null,"size_bytes":2380,"size_label":"2.3 KB","content_mode":"cms","notes":"Spesifikasi produk 5 tahap alur OmniInvoice AI berbasis QwenWork & Qwen Multimodal AI."}'),
        ('fsd', 'DOC-OMNI-FSD-001', 'OmniInvoice AI — Functional Specification Document (FSD)', 'v1.0.0', 'Published',
            '{"filename":"FSD_OmniInvoice_AI_v1.0.html","file_path":null,"size_bytes":2150,"size_label":"2.1 KB","content_mode":"cms","notes":"Spesifikasi fungsional pipeline ingestion, OCR, extraction, validation rules, dan human review."}'),
        ('erd', 'DOC-OMNI-ERD-001', 'OmniInvoice AI — Entity Relationship Diagram (ERD)', 'v1.0.0', 'Published',
            '{"filename":"ERD_OmniInvoice_AI_v1.0.html","file_path":null,"size_bytes":1920,"size_label":"1.9 KB","content_mode":"cms","notes":"Rancangan struktur entitas sumber invoice, header/item ekstraksi, validasi, dan review log."}'),
        ('blueprint', 'DOC-OMNI-BLU-001', 'OmniInvoice AI — QwenWork & Multimodal AI Architecture Blueprint', 'v1.0.0', 'Published',
            '{"filename":"Blueprint_OmniInvoice_AI_v1.0.html","file_path":null,"size_bytes":2048,"size_label":"2.0 KB","content_mode":"cms","notes":"Topologi arsitektur omnichannel collection, QwenWork AI layer, dan integrasi ERP Finance."}')
    ) AS d(doc_type, doc_code, title, latest_version, status, content_json)
    INNER JOIN public.workspace_document_type dt ON dt.slug = d.doc_type
    WHERE NOT EXISTS (
        SELECT 1 FROM public.workspace_documents existing WHERE existing.doc_code = d.doc_code
    );

    -- Sinkronkan kolom file (filename, size_bytes, size_label)
    UPDATE public.workspace_documents
    SET filename   = COALESCE(filename, content_json::jsonb ->> 'filename'),
        size_bytes = COALESCE(size_bytes, NULLIF(content_json::jsonb ->> 'size_bytes', '')::BIGINT),
        size_label = COALESCE(size_label, content_json::jsonb ->> 'size_label')
    WHERE doc_code LIKE 'DOC-OMNI-%'
      AND content_json IS NOT NULL
      AND TRIM(content_json) LIKE '{%}';

    -- Sinkronkan content_mode & content_body
    UPDATE public.workspace_documents
    SET content_mode = 'cms',
        content_body = CASE doc_code
            WHEN 'DOC-OMNI-BRD-001' THEN v_brdHtml
            WHEN 'DOC-OMNI-PRD-001' THEN v_prdHtml
            WHEN 'DOC-OMNI-FSD-001' THEN v_fsdHtml
            WHEN 'DOC-OMNI-ERD-001' THEN v_erdHtml
            WHEN 'DOC-OMNI-BLU-001' THEN v_blueprintHtml
            ELSE content_body
        END
    WHERE doc_code LIKE 'DOC-OMNI-%';
    -- Seed Riwayat Versi Awal (public.workspace_document_versions)
    INSERT INTO public.workspace_document_versions (
        document_id,
        version,
        changelog,
        snapshot_json,
        released_by,
        released_at,
        created_at,
        updated_at
    )
    SELECT
        doc.id, doc.latest_version, 'Initial OmniInvoice AI baseline documentation.', doc.content_json, v_docUserId, v_now4, v_now4, v_now4
    FROM public.workspace_documents doc
    WHERE doc.doc_code LIKE 'DOC-OMNI-%'
      AND NOT EXISTS (
        SELECT 1 FROM public.workspace_document_versions v
        WHERE v.document_id = doc.id AND v.version = doc.latest_version
    );
END IF;
END $$;
