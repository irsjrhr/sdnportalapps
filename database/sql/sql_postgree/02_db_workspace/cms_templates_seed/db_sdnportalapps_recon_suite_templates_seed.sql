-- =============================================================================
-- ARXINO DMS / SDN Project Management
-- Seed: 4 Reusable CMS Templates (FSD, PRD, ERD, Blueprint) - Format Templating
-- Tabel: public.workspace_cms_templates + public.workspace_documenttype_has_template
-- =============================================================================

DO $$
DECLARE
    v_now TIMESTAMP(0) := CURRENT_TIMESTAMP;
    v_fsdTypeId BIGINT;
    v_prdTypeId BIGINT;
    v_erdTypeId BIGINT;
    v_blpTypeId BIGINT;
    v_fsdCode VARCHAR(60);
    v_fsdHtml TEXT;
    v_fsdTplId BIGINT := (SELECT id FROM public.workspace_cms_templates WHERE template_code = v_fsdCode);
    v_prdCode VARCHAR(60);
    v_prdHtml TEXT;
    v_prdTplId BIGINT := (SELECT id FROM public.workspace_cms_templates WHERE template_code = v_prdCode);
    v_erdCode VARCHAR(60);
    v_erdHtml TEXT;
    v_erdTplId BIGINT := (SELECT id FROM public.workspace_cms_templates WHERE template_code = v_erdCode);
    v_blpCode VARCHAR(60);
    v_blpHtml TEXT;
    v_blpTplId BIGINT := (SELECT id FROM public.workspace_cms_templates WHERE template_code = v_blpCode);
BEGIN

v_fsdTypeId := (SELECT id FROM public.workspace_document_type WHERE slug = 'fsd');
v_prdTypeId := (SELECT id FROM public.workspace_document_type WHERE slug = 'prd');
v_erdTypeId := (SELECT id FROM public.workspace_document_type WHERE slug = 'erd');
v_blpTypeId := (SELECT id FROM public.workspace_document_type WHERE slug = 'blueprint');
-- =============================================================================
-- 1. Template FSD (TPL-FSD-MATRIX-01)
-- =============================================================================
v_fsdCode := 'TPL-FSD-MATRIX-01';
v_fsdHtml := '<div class="fsd-table-document">

    <div class="mb-4">
        <h4 class="fw-bold text-dark border-bottom pb-2 mb-3">1. Document Information &amp; Traceability</h4>
        <table class="table table-bordered table-sm align-middle mb-0">
            <tbody>
                <tr>
                    <th class="w-25 bg-light text-secondary">FSD Code</th>
                    <td class="w-25 font-monospace fw-bold text-success">[FSD-XXX]</td>
                    <th class="w-25 bg-light text-secondary">Tanggal Disetujui</th>
                    <td class="w-25 font-monospace text-dark">[DD Month YYYY]</td>
                </tr>
                <tr>
                    <th class="bg-light text-secondary">Judul Dokumen</th>
                    <td colspan="3" class="fw-bold text-dark">[Functional Specification Document - Nama Sistem / Modul]</td>
                </tr>
                <tr>
                    <th class="bg-light text-secondary">Referensi BRD</th>
                    <td class="font-monospace fw-bold text-primary">[BRD-XXX]</td>
                    <th class="bg-light text-secondary">Referensi Change Request</th>
                    <td class="font-monospace text-dark fw-bold">[CR-YYYYMM-XXX]</td>
                </tr>
                <tr>
                    <th class="bg-light text-secondary">Status FSD</th>
                    <td><span class="badge bg-success">[Draft / Approved]</span></td>
                    <th class="bg-light text-secondary">Target Environment</th>
                    <td><span class="badge bg-dark">[Production / Staging]</span></td>
                </tr>
            </tbody>
        </table>
    </div>

    <div class="mb-4">
        <h4 class="fw-bold text-dark border-bottom pb-2 mb-3">2. System Architecture &amp; Processing Pipeline</h4>
        <div class="table-responsive">
            <table class="table table-bordered table-sm align-middle mb-0">
                <thead class="table-dark">
                    <tr>
                        <th style="width: 20%;">Komponen Pipeline</th>
                        <th style="width: 25%;">Service Layer</th>
                        <th style="width: 25%;">Sumber Data &amp; Frekuensi</th>
                        <th style="width: 30%;">Keluaran &amp; Integritas Data</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td><strong>[Komponen 1]</strong></td>
                        <td><code>[NamaService]</code></td>
                        <td>[Sumber data / jadwal batch]</td>
                        <td>[Output &amp; validasi staging]</td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>

    <div class="mb-4">
        <h4 class="fw-bold text-dark border-bottom pb-2 mb-3">3. Spesifikasi Fungsional Data Grouping &amp; Field Mapping</h4>
        <table class="table table-bordered table-sm align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th style="width: 15%;">Kode Field</th>
                    <th style="width: 25%;">Kategori / Label</th>
                    <th style="width: 20%;">Sumber A</th>
                    <th style="width: 20%;">Sumber B</th>
                    <th style="width: 20%;">Logika / Formula</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td><code>[field_code]</code></td>
                    <td>[Nama Kategori]</td>
                    <td>[Mapping Sumber A]</td>
                    <td>[Mapping Sumber B]</td>
                    <td>[Formula perhitungan / aturan validasi]</td>
                </tr>
            </tbody>
        </table>
    </div>

    <div class="mb-4">
        <h4 class="fw-bold text-dark border-bottom pb-2 mb-3">4. Skema Data &amp; Kamus Field</h4>
        <table class="table table-bordered table-sm align-middle mb-0">
            <thead class="table-dark">
                <tr>
                    <th style="width: 20%;">Nama Kolom</th>
                    <th style="width: 15%;">Tipe Data</th>
                    <th style="width: 25%;">Atribut / Default</th>
                    <th style="width: 40%;">Deskripsi Fungsional</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td><code>[column_name]</code></td>
                    <td><code>[VARCHAR / BIGINT]</code></td>
                    <td>[Not Null / Default]</td>
                    <td>[Penjelasan fungsi kolom]</td>
                </tr>
            </tbody>
        </table>
    </div>

    <div>
        <h4 class="fw-bold text-dark border-bottom pb-2 mb-3">5. Non-Functional Requirements &amp; Panduan Developer</h4>
        <ul>
            <li><strong>Response Time</strong>: [Target SLA waktu muat, mis. &lt; 1,5 detik].</li>
            <li><strong>Optimasi Query</strong>: [Strategi indexing / batch query].</li>
            <li><strong>Export / Reporting</strong>: [Format ekspor &amp; konsistensi struktur kolom].</li>
        </ul>
    </div>

</div>';
IF EXISTS (SELECT 1 FROM public.workspace_cms_templates WHERE template_code = v_fsdCode) THEN
    UPDATE public.workspace_cms_templates SET title = 'Template FSD Pipeline, Grouping & Matrix', description = 'Template FSD terstruktur dengan tabel Bootstrap (Traceability, Pipeline Service, Field Mapping, Kamus Data, dan NFR).', content_body = v_fsdHtml, is_active = TRUE, updated_at = v_now WHERE template_code = v_fsdCode;
ELSE
    INSERT INTO public.workspace_cms_templates (template_code, title, description, content_body, is_active, sort_order, created_at, updated_at)
    VALUES (v_fsdCode, 'Template FSD Pipeline, Grouping & Matrix', 'Template FSD terstruktur dengan tabel Bootstrap (Traceability, Pipeline Service, Field Mapping, Kamus Data, dan NFR).', v_fsdHtml, TRUE, 9, v_now, v_now);
END IF;

IF v_fsdTypeId IS NOT NULL AND v_fsdTplId IS NOT NULL AND NOT EXISTS (SELECT 1 FROM public.workspace_documenttype_has_template WHERE document_type_id = v_fsdTypeId AND cms_template_id = v_fsdTplId) THEN
    INSERT INTO public.workspace_documenttype_has_template (document_type_id, cms_template_id, is_default, sort_order, created_at, updated_at) VALUES (v_fsdTypeId, v_fsdTplId, FALSE, 9, v_now, v_now);
END IF;

-- =============================================================================
-- 2. Template PRD (TPL-PRD-MATRIX-01)
-- =============================================================================
v_prdCode := 'TPL-PRD-MATRIX-01';
v_prdHtml := '<div class="prd-table-document">

    <div class="mb-4">
        <h4 class="fw-bold text-dark border-bottom pb-2 mb-3">1. Product Overview &amp; Metadata</h4>
        <table class="table table-bordered table-sm align-middle mb-0">
            <tbody>
                <tr>
                    <th class="w-25 bg-light text-secondary">PRD Code</th>
                    <td class="w-25 font-monospace fw-bold text-primary">[PRD-XXX]</td>
                    <th class="w-25 bg-light text-secondary">Tanggal Rilis</th>
                    <td class="w-25 font-monospace text-dark">[DD Month YYYY]</td>
                </tr>
                <tr>
                    <th class="bg-light text-secondary">Nama Produk / Fitur</th>
                    <td colspan="3" class="fw-bold text-dark">[Nama Produk / Inisiatif]</td>
                </tr>
                <tr>
                    <th class="bg-light text-secondary">Referensi Dokumen</th>
                    <td class="font-monospace">[BRD-XXX / FSD-XXX]</td>
                    <th class="bg-light text-secondary">Target Pengguna</th>
                    <td>[Daftar Persona / Role Pengguna]</td>
                </tr>
            </tbody>
        </table>
    </div>

    <div class="mb-4">
        <h4 class="fw-bold text-dark border-bottom pb-2 mb-3">2. Product Goals &amp; Success Metrics (KPI)</h4>
        <table class="table table-bordered table-sm align-middle mb-0">
            <thead class="table-dark">
                <tr>
                    <th style="width: 5%;" class="text-center">No</th>
                    <th style="width: 25%;">Objective</th>
                    <th style="width: 35%;">Key Result / KPI</th>
                    <th style="width: 35%;">Target Baseline</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td class="text-center fw-bold">1</td>
                    <td class="fw-semibold">[Objective 1]</td>
                    <td>[Metrik keberhasilan yang diukur]</td>
                    <td>[Target angka / SLA]</td>
                </tr>
            </tbody>
        </table>
    </div>

    <div>
        <h4 class="fw-bold text-dark border-bottom pb-2 mb-3">3. User Stories &amp; Acceptance Criteria</h4>
        <table class="table table-bordered table-sm align-middle mb-0">
            <thead class="table-dark">
                <tr>
                    <th style="width: 12%;">ID</th>
                    <th style="width: 20%;">Persona</th>
                    <th style="width: 33%;">User Story</th>
                    <th style="width: 35%;">Acceptance Criteria</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td class="font-monospace fw-bold">US-01</td>
                    <td>[Role / Persona]</td>
                    <td>[Sebagai ..., saya ingin ..., agar ...]</td>
                    <td>[Kondisi terukur agar fitur dinyatakan lulus UAT]</td>
                </tr>
            </tbody>
        </table>
    </div>

</div>';
IF EXISTS (SELECT 1 FROM public.workspace_cms_templates WHERE template_code = v_prdCode) THEN
    UPDATE public.workspace_cms_templates SET title = 'Template PRD Goals, KPI & User Stories', description = 'Template PRD terstruktur dengan tabel Bootstrap (Product Overview, KPI/OKR, dan User Stories + Acceptance Criteria).', content_body = v_prdHtml, is_active = TRUE, updated_at = v_now WHERE template_code = v_prdCode;
ELSE
    INSERT INTO public.workspace_cms_templates (template_code, title, description, content_body, is_active, sort_order, created_at, updated_at)
    VALUES (v_prdCode, 'Template PRD Goals, KPI & User Stories', 'Template PRD terstruktur dengan tabel Bootstrap (Product Overview, KPI/OKR, dan User Stories + Acceptance Criteria).', v_prdHtml, TRUE, 10, v_now, v_now);
END IF;

IF v_prdTypeId IS NOT NULL AND v_prdTplId IS NOT NULL AND NOT EXISTS (SELECT 1 FROM public.workspace_documenttype_has_template WHERE document_type_id = v_prdTypeId AND cms_template_id = v_prdTplId) THEN
    INSERT INTO public.workspace_documenttype_has_template (document_type_id, cms_template_id, is_default, sort_order, created_at, updated_at) VALUES (v_prdTypeId, v_prdTplId, FALSE, 10, v_now, v_now);
END IF;

-- =============================================================================
-- 3. Template ERD (TPL-ERD-MATRIX-01)
-- =============================================================================
v_erdCode := 'TPL-ERD-MATRIX-01';
v_erdHtml := '<div class="erd-table-document">

    <div class="mb-4">
        <h4 class="fw-bold text-dark border-bottom pb-2 mb-3">1. Informasi Skema Database</h4>
        <table class="table table-bordered table-sm align-middle mb-0">
            <tbody>
                <tr>
                    <th class="w-25 bg-light text-secondary">ERD Code</th>
                    <td class="w-25 font-monospace fw-bold text-warning">[ERD-XXX]</td>
                    <th class="w-25 bg-light text-secondary">Database Engine</th>
                    <td class="w-25 font-monospace">[SQL Server / PostgreSQL]</td>
                </tr>
                <tr>
                    <th class="bg-light text-secondary">Cakupan Entitas</th>
                    <td colspan="3">[Daftar domain tabel dan lingkup modul database]</td>
                </tr>
            </tbody>
        </table>
    </div>

    <div class="mb-4">
        <h4 class="fw-bold text-dark border-bottom pb-2 mb-3">2. Daftar Entitas Inti &amp; Relasi</h4>
        <table class="table table-bordered table-sm align-middle mb-0">
            <thead class="table-dark">
                <tr>
                    <th style="width: 24%;">Tabel / Entitas</th>
                    <th style="width: 22%;">Primary Key &amp; Index</th>
                    <th style="width: 24%;">Relasi / Foreign Key</th>
                    <th style="width: 30%;">Fungsi Penyimpanan</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td class="font-monospace fw-bold">[nama_tabel]</td>
                    <td><code>id (PK)</code>, [Index]</td>
                    <td><code>[fk_col -> parent(id)]</code></td>
                    <td>[Deskripsi data yang disimpan]</td>
                </tr>
            </tbody>
        </table>
    </div>

    <div>
        <h4 class="fw-bold text-dark border-bottom pb-2 mb-3">3. Stored Procedures / Views</h4>
        <table class="table table-bordered table-sm align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th style="width: 35%;">Nama Stored Procedure / View</th>
                    <th style="width: 25%;">Parameter</th>
                    <th style="width: 40%;">Output &amp; Kegunaan</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td><code>[sp_NamaStoredProcedure]</code></td>
                    <td><code>[v_param1, v_param2]</code></td>
                    <td>[Deskripsi hasil agregasi / query]</td>
                </tr>
            </tbody>
        </table>
    </div>

</div>';
IF EXISTS (SELECT 1 FROM public.workspace_cms_templates WHERE template_code = v_erdCode) THEN
    UPDATE public.workspace_cms_templates SET title = 'Template ERD Skema Database, Relasi & SP', description = 'Template ERD terstruktur dengan tabel Bootstrap (Informasi Skema, Entitas & FK Constraint, dan Stored Procedures).', content_body = v_erdHtml, is_active = TRUE, updated_at = v_now WHERE template_code = v_erdCode;
ELSE
    INSERT INTO public.workspace_cms_templates (template_code, title, description, content_body, is_active, sort_order, created_at, updated_at)
    VALUES (v_erdCode, 'Template ERD Skema Database, Relasi & SP', 'Template ERD terstruktur dengan tabel Bootstrap (Informasi Skema, Entitas & FK Constraint, dan Stored Procedures).', v_erdHtml, TRUE, 11, v_now, v_now);
END IF;

IF v_erdTypeId IS NOT NULL AND v_erdTplId IS NOT NULL AND NOT EXISTS (SELECT 1 FROM public.workspace_documenttype_has_template WHERE document_type_id = v_erdTypeId AND cms_template_id = v_erdTplId) THEN
    INSERT INTO public.workspace_documenttype_has_template (document_type_id, cms_template_id, is_default, sort_order, created_at, updated_at) VALUES (v_erdTypeId, v_erdTplId, FALSE, 11, v_now, v_now);
END IF;

-- =============================================================================
-- 4. Template Blueprint (TPL-BLP-MATRIX-01)
-- =============================================================================
v_blpCode := 'TPL-BLP-MATRIX-01';
v_blpHtml := '<div class="blueprint-table-document">

    <div class="mb-4">
        <h4 class="fw-bold text-dark border-bottom pb-2 mb-3">1. System Blueprint &amp; Architecture Overview</h4>
        <table class="table table-bordered table-sm align-middle mb-0">
            <tbody>
                <tr>
                    <th class="w-25 bg-light text-secondary">Blueprint Code</th>
                    <td class="w-25 font-monospace fw-bold text-danger">[BLP-XXX]</td>
                    <th class="w-25 bg-light text-secondary">Architecture Style</th>
                    <td class="w-25 fw-semibold">[Modular Monolith / Microservices]</td>
                </tr>
                <tr>
                    <th class="bg-light text-secondary">Target Stack</th>
                    <td colspan="3">[Laravel 12, SQL Server, Bootstrap 5, Redis/Queue, dsb.]</td>
                </tr>
            </tbody>
        </table>
    </div>

    <div class="mb-4">
        <h4 class="fw-bold text-dark border-bottom pb-2 mb-3">2. Layering &amp; Integrasi Sistem</h4>
        <table class="table table-bordered table-sm align-middle mb-0">
            <thead class="table-dark">
                <tr>
                    <th style="width: 18%;">Layer</th>
                    <th style="width: 27%;">Komponen Utama</th>
                    <th style="width: 55%;">Tanggung Jawab &amp; Alur Data</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td class="fw-bold">1. Presentation</td>
                    <td><code>[Controller + Blade Async]</code></td>
                    <td>[UI, Filter, Modal, Export]</td>
                </tr>
                <tr>
                    <td class="fw-bold">2. Pipeline / Facade</td>
                    <td><code>[Facade + Service]</code></td>
                    <td>[Orkestrasi Sync/Async &amp; Audit Log]</td>
                </tr>
                <tr>
                    <td class="fw-bold">3. Data &amp; Integration</td>
                    <td><code>[Models / DB / External API]</code></td>
                    <td>[Penyimpanan, Observer, &amp; Integrasi antar sistem]</td>
                </tr>
            </tbody>
        </table>
    </div>

    <div>
        <h4 class="fw-bold text-dark border-bottom pb-2 mb-3">3. Deployment, Security &amp; Observability</h4>
        <table class="table table-bordered table-sm align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th style="width: 25%;">Aspek</th>
                    <th style="width: 75%;">Standar Implementasi</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td class="fw-semibold">Access Control (RBAC)</td>
                    <td>[Aturan middleware, permission aplikasi, &amp; scope proyek]</td>
                </tr>
                <tr>
                    <td class="fw-semibold">Audit &amp; Logging</td>
                    <td>[Pencatatan Observer log_models &amp; log_services]</td>
                </tr>
                <tr>
                    <td class="fw-semibold">Error Handling &amp; Recovery</td>
                    <td>[Penanganan timeout, retry, &amp; carry-over data]</td>
                </tr>
            </tbody>
        </table>
    </div>

</div>';
IF EXISTS (SELECT 1 FROM public.workspace_cms_templates WHERE template_code = v_blpCode) THEN
    UPDATE public.workspace_cms_templates SET title = 'Template System Blueprint & Architecture', description = 'Template Blueprint terstruktur dengan tabel Bootstrap (Architecture Overview, Layering Sistem, dan Deployment/Security/Observability).', content_body = v_blpHtml, is_active = TRUE, updated_at = v_now WHERE template_code = v_blpCode;
ELSE
    INSERT INTO public.workspace_cms_templates (template_code, title, description, content_body, is_active, sort_order, created_at, updated_at)
    VALUES (v_blpCode, 'Template System Blueprint & Architecture', 'Template Blueprint terstruktur dengan tabel Bootstrap (Architecture Overview, Layering Sistem, dan Deployment/Security/Observability).', v_blpHtml, TRUE, 12, v_now, v_now);
END IF;

IF v_blpTypeId IS NOT NULL AND v_blpTplId IS NOT NULL AND NOT EXISTS (SELECT 1 FROM public.workspace_documenttype_has_template WHERE document_type_id = v_blpTypeId AND cms_template_id = v_blpTplId) THEN
    INSERT INTO public.workspace_documenttype_has_template (document_type_id, cms_template_id, is_default, sort_order, created_at, updated_at) VALUES (v_blpTypeId, v_blpTplId, FALSE, 12, v_now, v_now);
END IF;
END $$;
