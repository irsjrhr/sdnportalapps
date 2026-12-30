<?php

declare(strict_types=1);

namespace App\Exports\Workspace;

use App\Models\Workspace\WorkspaceProject;
use Illuminate\Support\Collection;
use RuntimeException;
use ZipArchive;

/**
 * Generator file Excel (.xlsx) 3-sheet native tanpa dependency eksternal
 * untuk export lengkap 1 proyek pada modul Kanban Task:
 *   Sheet 1: Project Summary & Governance
 *   Sheet 2: Kanban Tasks
 *   Sheet 3: Team & Documents
 */
class KanbanProjectTaskXlsxExport
{
    public static function generate(
        WorkspaceProject $project,
        Collection $tasks,
        Collection $members,
        Collection $documents,
        array $meta = []
    ): string {
        $tmpFile = tempnam(sys_get_temp_dir(), 'ws_prj_xlsx_');
        if ($tmpFile === false) {
            throw new RuntimeException('Gagal membuat file sementara untuk export Excel proyek.');
        }

        $zip = new ZipArchive();
        if ($zip->open($tmpFile, ZipArchive::CREATE | ZipArchive::OVERWRITE) !== true) {
            @unlink($tmpFile);
            throw new RuntimeException('Gagal membuka arsip XLSX.');
        }

        $zip->addFromString('[Content_Types].xml', self::contentTypesXml());
        $zip->addFromString('_rels/.rels', self::relsXml());
        $zip->addFromString('xl/workbook.xml', self::workbookXml());
        $zip->addFromString('xl/_rels/workbook.xml.rels', self::workbookRelsXml());
        $zip->addFromString('xl/styles.xml', self::stylesXml());
        $zip->addFromString('xl/worksheets/sheet1.xml', self::projectSummarySheetXml($project, $tasks, $members, $documents, $meta));
        $zip->addFromString('xl/worksheets/sheet2.xml', self::tasksSheetXml($project, $tasks, $meta));
        [$sheet3Xml, $sheet3RelsXml] = self::teamAndDocsSheetXml($project, $members, $documents, $meta);
        $zip->addFromString('xl/worksheets/sheet3.xml', $sheet3Xml);
        if ($sheet3RelsXml !== null) {
            $zip->addFromString('xl/worksheets/_rels/sheet3.xml.rels', $sheet3RelsXml);
        }

        $zip->close();

        return $tmpFile;
    }

    private static function esc(string $value): string
    {
        // Strip invalid XML 1.0 control characters
        $clean = preg_replace('/[\x00-\x08\x0B\x0C\x0E-\x1F\x7F]/u', '', $value) ?? $value;

        return htmlspecialchars($clean, ENT_XML1 | ENT_QUOTES, 'UTF-8');
    }

    private static function colLetter(int $index): string
    {
        $letter = '';
        while ($index > 0) {
            $mod = ($index - 1) % 26;
            $letter = chr(65 + $mod) . $letter;
            $index = intdiv($index - $mod - 1, 26);
        }

        return $letter;
    }

    private static function strCell(string $ref, string $value, int $style): string
    {
        return '<c r="' . $ref . '" t="inlineStr" s="' . $style . '"><is><t xml:space="preserve">' . self::esc($value) . '</t></is></c>';
    }

    private static function numCell(string $ref, float|int $value, int $style): string
    {
        return '<c r="' . $ref . '" t="n" s="' . $style . '"><v>' . $value . '</v></c>';
    }

    private static function bannerRow(int $rowIdx, int $colCount, string $text, int $style, float $height): string
    {
        $cells = '';
        for ($c = 1; $c <= $colCount; $c++) {
            $cells .= self::strCell(self::colLetter($c) . $rowIdx, $c === 1 ? $text : '', $style);
        }

        return '<row r="' . $rowIdx . '" ht="' . $height . '" customHeight="1">' . $cells . '</row>';
    }

    private static function projectSummarySheetXml(
        WorkspaceProject $project,
        Collection $tasks,
        Collection $members,
        Collection $documents,
        array $meta
    ): string {
        $generatedAt = (string) ($meta['generated_at'] ?? now()->format('d M Y H:i:s'));
        $search = trim((string) ($meta['search'] ?? ''));
        $priorityFilter = trim((string) ($meta['priority'] ?? ''));

        $totalTasks = $tasks->count();
        $todoCount = $tasks->filter(fn ($t) => in_array(strtolower((string) $t->status), ['todo', 'backlog', 'pending'], true))->count();
        $inProgressCount = $tasks->filter(fn ($t) => in_array(strtolower((string) $t->status), ['in-progress', 'in_progress', 'doing'], true))->count();
        $reviewCount = $tasks->filter(fn ($t) => in_array(strtolower((string) $t->status), ['review', 'in_review', 'testing'], true))->count();
        $doneCount = $tasks->filter(fn ($t) => in_array(strtolower((string) $t->status), ['completed', 'done'], true))->count();
        $totalHours = round((float) $tasks->sum(fn ($t) => (float) ($t->estimate_hours ?? 0)), 2);
        $completionPct = $totalTasks > 0 ? round(($doneCount / $totalTasks) * 100, 1) : (float) ($project->progress ?? 0);

        $subLine = "Generated: {$generatedAt}   |   Kode Proyek: {$project->code}"
            . ($search !== '' ? "   |   Filter Pencarian: \"{$search}\"" : '')
            . ($priorityFilter !== '' ? "   |   Prioritas: {$priorityFilter}" : '');

        $rows = [];
        $rows[] = self::bannerRow(1, 4, 'PROJECT SUMMARY & GOVERNANCE REPORT — ' . strtoupper((string) $project->title), 1, 30);
        $rows[] = self::bannerRow(2, 4, $subLine, 2, 20);
        $rows[] = '<row r="3" ht="10" customHeight="1"/>';

        // Section A: Informasi & Governance Proyek
        $rows[] = self::bannerRow(4, 4, 'A. INFORMASI PROYEK & GOVERNANCE', 4, 24);

        $profileFields = [
            ['Kode Proyek', (string) ($project->code ?? '-')],
            ['Nama Proyek / Sistem', (string) ($project->title ?? '-')],
            ['Kategori / Type', (string) ($project->category ?: '-')],
            ['Production Domain', (string) ($project->domain ?: '-')],
            ['Dev Status', strtoupper((string) ($project->status ?: '-'))],
            ['Priority', (string) ($project->priority ?: 'Normal')],
            ['Progress Proyek (%)', (string) ((int) ($project->progress ?? 0)) . '%'],
            ['PIC Dev (Project Lead)', (string) ($project->lead?->name ?? '-')],
            ['Affected Team', (string) ($project->affected_team ?: '-')],
            ['PIC User (Business Owner)', (string) ($project->pic_user ?: '-')],
            ['Start Date', $project->start_date ? $project->start_date->format('Y-m-d') : '-'],
            ['Target / Due Date', $project->due_date ? $project->due_date->format('Y-m-d') : '-'],
            ['Workaround', (string) ($project->workaround ?: '-')],
            ['Action Plan', (string) ($project->action_plan ?: '-')],
            ['Historical Data', (string) ($project->historical_data ?: '-')],
            ['Deskripsi / Note', (string) ($project->description ?: '-')],
        ];

        $merges = ['A1:D1', 'A2:D2', 'A4:D4'];
        $r = 5;
        foreach ($profileFields as $idx => [$label, $val]) {
            $isAlt = ($idx % 2) === 1;
            $valStyle = $isAlt ? 11 : 10; // wrapped text
            $lblStyle = $isAlt ? 3 : 3;
            $lineCount = max(1, substr_count($val, "\n") + 1, (int) ceil(mb_strlen($val) / 85));
            $ht = min(140, max(21, $lineCount * 16 + 6));

            $rows[] = '<row r="' . $r . '" ht="' . $ht . '" customHeight="1">'
                . self::strCell("A{$r}", $label, $lblStyle)
                . self::strCell("B{$r}", $val, $valStyle)
                . self::strCell("C{$r}", '', $valStyle)
                . self::strCell("D{$r}", '', $valStyle)
                . '</row>';
            $merges[] = "B{$r}:D{$r}";
            $r++;
        }

        $rows[] = '<row r="' . $r . '" ht="12" customHeight="1"/>';
        $r++;

        // Section B: Ringkasan KPI
        $rows[] = self::bannerRow($r, 4, 'B. RINGKASAN KPI PROYEK', 4, 24);
        $merges[] = "A{$r}:D{$r}";
        $r++;

        $kpiPairs = [
            ['Total Tasks', $totalTasks, 'Task Completed (Done)', $doneCount],
            ['Task To Do', $todoCount, 'Task In Progress', $inProgressCount],
            ['Task Review / Testing', $reviewCount, 'Completion Rate (%)', $completionPct],
            ['Total Estimate Hours', $totalHours, 'Total Anggota / Dokumen', $members->count() . ' Anggota / ' . $documents->count() . ' Dokumen'],
        ];

        foreach ($kpiPairs as $idx => [$k1, $v1, $k2, $v2]) {
            $sVal = ($idx % 2 === 1) ? 7 : 6;
            $cB = is_numeric($v1) ? self::numCell("B{$r}", $v1, $sVal) : self::strCell("B{$r}", (string) $v1, $sVal);
            $cD = is_numeric($v2) ? self::numCell("D{$r}", $v2, $sVal) : self::strCell("D{$r}", (string) $v2, $sVal);
            $rows[] = '<row r="' . $r . '" ht="22" customHeight="1">'
                . self::strCell("A{$r}", $k1, 3)
                . $cB
                . self::strCell("C{$r}", $k2, 3)
                . $cD
                . '</row>';
            $r++;
        }

        return self::wrapWorksheet([28, 30, 28, 36], $rows, $merges, null);
    }

    private static function tasksSheetXml(WorkspaceProject $project, Collection $tasks, array $meta): string
    {
        $generatedAt = (string) ($meta['generated_at'] ?? now()->format('d M Y H:i:s'));
        $colCount = 13;
        $rows = [];
        $rows[] = self::bannerRow(1, $colCount, "DAFTAR KANBAN TASKS — {$project->code} ({$project->title})", 1, 30);
        $rows[] = self::bannerRow(2, $colCount, "Generated: {$generatedAt}   |   Total Tasks: {$tasks->count()}", 2, 20);
        $rows[] = '<row r="3" ht="10" customHeight="1"/>';

        $headers = [
            'No', 'Task Code', 'Judul Task', 'Status', 'Prioritas', 'SLA Tier',
            'Assignee', 'Progress (%)', 'Estimate (Jam)', 'Start Date', 'Due Date', 'Tags', 'Deskripsi',
        ];
        $hCells = '';
        foreach ($headers as $idx => $h) {
            $hCells .= self::strCell(self::colLetter($idx + 1) . '4', $h, 4);
        }
        $rows[] = '<row r="4" ht="24" customHeight="1">' . $hCells . '</row>';

        $r = 5;
        $no = 1;
        $totalEst = 0.0;
        $totalProg = 0;

        foreach ($tasks as $t) {
            $isAlt = ($no % 2) === 0;
            $sTxt = $isAlt ? 7 : 6;
            $sWrap = $isAlt ? 11 : 10;
            $sNum = $isAlt ? 9 : 8;
            $sCtr = $isAlt ? 13 : 12;

            $est = round((float) ($t->estimate_hours ?? 0), 2);
            $prog = (int) ($t->progress ?? 0);
            $totalEst += $est;
            $totalProg += $prog;

            $desc = trim(strip_tags((string) ($t->description ?? '')));
            $tags = is_array($t->tags) ? implode(', ', $t->tags) : (string) ($t->tags ?? '');

            $rows[] = '<row r="' . $r . '" ht="22" customHeight="1">'
                . self::numCell("A{$r}", $no, $sCtr)
                . self::strCell("B{$r}", (string) ($t->task_code ?: ('#' . $t->id)), $sCtr)
                . self::strCell("C{$r}", (string) ($t->title ?? ''), $sWrap)
                . self::strCell("D{$r}", strtoupper((string) ($t->status ?? 'todo')), $sCtr)
                . self::strCell("E{$r}", (string) ($t->priority ?? 'Normal'), $sCtr)
                . self::strCell("F{$r}", (string) ($t->slaTier?->name ?? '-'), $sTxt)
                . self::strCell("G{$r}", (string) ($t->assignee?->name ?? 'Unassigned'), $sTxt)
                . self::numCell("H{$r}", $prog, $sNum)
                . self::numCell("I{$r}", $est, $sNum)
                . self::strCell("J{$r}", $t->start_date ? $t->start_date->format('Y-m-d') : '-', $sCtr)
                . self::strCell("K{$r}", $t->due_date ? $t->due_date->format('Y-m-d') : '-', $sCtr)
                . self::strCell("L{$r}", $tags !== '' ? $tags : '-', $sTxt)
                . self::strCell("M{$r}", $desc !== '' ? $desc : '-', $sWrap)
                . '</row>';

            $r++;
            $no++;
        }

        if ($tasks->isEmpty()) {
            $rows[] = '<row r="5" ht="24" customHeight="1">'
                . self::strCell('A5', 'Belum ada task pada proyek ini sesuai filter.', 6)
                . '</row>';
            $merges = ['A1:M1', 'A2:M2', 'A5:M5'];
            $autoFilter = null;
        } else {
            $avgProg = round($totalProg / max(1, $tasks->count()), 1);
            $rows[] = '<row r="' . $r . '" ht="24" customHeight="1">'
                . self::strCell("A{$r}", '', 5)
                . self::strCell("B{$r}", 'TOTAL', 5)
                . self::strCell("C{$r}", $tasks->count() . ' Tasks', 5)
                . self::strCell("D{$r}", '', 5)
                . self::strCell("E{$r}", '', 5)
                . self::strCell("F{$r}", '', 5)
                . self::strCell("G{$r}", 'Rata-rata Progress / Total Jam', 5)
                . self::numCell("H{$r}", $avgProg, 5)
                . self::numCell("I{$r}", round($totalEst, 2), 5)
                . self::strCell("J{$r}", '', 5)
                . self::strCell("K{$r}", '', 5)
                . self::strCell("L{$r}", '', 5)
                . self::strCell("M{$r}", '', 5)
                . '</row>';
            $merges = ['A1:M1', 'A2:M2'];
            $autoFilter = 'A4:M' . ($r - 1);
        }

        return self::wrapWorksheet([6, 15, 36, 14, 12, 16, 22, 13, 14, 13, 13, 20, 42], $rows, $merges, $autoFilter);
    }

    /**
     * @return array{0: string, 1: ?string}
     */
    private static function teamAndDocsSheetXml(
        WorkspaceProject $project,
        Collection $members,
        Collection $documents,
        array $meta
    ): array {
        $generatedAt = (string) ($meta['generated_at'] ?? now()->format('d M Y H:i:s'));
        $colCount = 11;
        $rows = [];
        $merges = ['A1:K1', 'A2:K2', 'A4:K4'];
        $hyperlinks = [];

        $rows[] = self::bannerRow(1, $colCount, "TEAM & DOCUMENTS — {$project->code} ({$project->title})", 1, 30);
        $rows[] = self::bannerRow(2, $colCount, "Generated: {$generatedAt}   |   Anggota: {$members->count()}   |   Dokumen: {$documents->count()}", 2, 20);
        $rows[] = '<row r="3" ht="10" customHeight="1"/>';

        // Section A: Team Members
        $rows[] = self::bannerRow(4, $colCount, 'A. ANGGOTA TIM PROYEK', 4, 24);
        $teamHeaders = ['No', 'Nama Anggota', 'Email', 'Project Role', 'Availability Status'];
        $thCells = '';
        for ($c = 1; $c <= $colCount; $c++) {
            $thCells .= self::strCell(self::colLetter($c) . '5', $teamHeaders[$c - 1] ?? '', 3);
        }
        $rows[] = '<row r="5" ht="22" customHeight="1">' . $thCells . '</row>';

        $r = 6;
        if ($members->isEmpty()) {
            $rows[] = '<row r="' . $r . '" ht="22" customHeight="1">' . self::strCell("A{$r}", 'Belum ada anggota tim terdaftar.', 6) . '</row>';
            $merges[] = "A{$r}:E{$r}";
            $r++;
        } else {
            $no = 1;
            foreach ($members as $m) {
                $isAlt = ($no % 2) === 0;
                $sTxt = $isAlt ? 7 : 6;
                $sCtr = $isAlt ? 13 : 12;
                $rows[] = '<row r="' . $r . '" ht="20" customHeight="1">'
                    . self::numCell("A{$r}", $no, $sCtr)
                    . self::strCell("B{$r}", (string) ($m->user?->name ?? ('User #' . $m->model_id)), $sTxt)
                    . self::strCell("C{$r}", (string) ($m->user?->email ?? '-'), $sTxt)
                    . self::strCell("D{$r}", (string) ($m->role?->name ?? '-'), $sTxt)
                    . self::strCell("E{$r}", (string) ($m->availability_status ?: 'available'), $sCtr)
                    . '</row>';
                $r++;
                $no++;
            }
        }

        $rows[] = '<row r="' . $r . '" ht="14" customHeight="1"/>';
        $r++;

        // Section B: Documents
        $rows[] = self::bannerRow($r, $colCount, 'B. DOKUMENTASI PROYEK (REFERENCE REQUIREMENT)', 4, 24);
        $merges[] = "A{$r}:K{$r}";
        $r++;

        $docHeaders = ['No', 'Kode Dokumen', 'Tipe', 'Judul Dokumen', 'Versi', 'Status', 'Mode', 'Nama File', 'Ukuran', 'Author / Updated', 'Link Dokumen'];
        $dhCells = '';
        foreach ($docHeaders as $idx => $h) {
            $dhCells .= self::strCell(self::colLetter($idx + 1) . $r, $h, 3);
        }
        $rows[] = '<row r="' . $r . '" ht="22" customHeight="1">' . $dhCells . '</row>';
        $r++;

        if ($documents->isEmpty()) {
            $rows[] = '<row r="' . $r . '" ht="22" customHeight="1">' . self::strCell("A{$r}", 'Belum ada dokumen terdaftar pada proyek ini.', 6) . '</row>';
            $merges[] = "A{$r}:K{$r}";
        } else {
            $no = 1;
            foreach ($documents as $d) {
                $isAlt = ($no % 2) === 0;
                $sTxt = $isAlt ? 7 : 6;
                $sCtr = $isAlt ? 13 : 12;
                $sLink = $isAlt ? 15 : 14;
                $authorInfo = trim((string) ($d->author?->name ?? '-'))
                    . ($d->updated_at ? ' (' . $d->updated_at->format('Y-m-d') . ')' : '');
                $docUrl = route('workspace.documentation.documents.show', ['document' => $d->id]);
                $rId = 'rId' . (count($hyperlinks) + 1);
                $hyperlinks[] = [
                    'ref' => "K{$r}",
                    'rId' => $rId,
                    'url' => $docUrl,
                ];

                $rows[] = '<row r="' . $r . '" ht="21" customHeight="1">'
                    . self::numCell("A{$r}", $no, $sCtr)
                    . self::strCell("B{$r}", (string) ($d->doc_code ?: ('DOC-' . $d->id)), $sCtr)
                    . self::strCell("C{$r}", strtoupper($d->resolveDocTypeSlug()), $sCtr)
                    . self::strCell("D{$r}", (string) ($d->title ?? ''), $sTxt)
                    . self::strCell("E{$r}", (string) ($d->latest_version ?: 'v1.0'), $sCtr)
                    . self::strCell("F{$r}", strtoupper((string) ($d->status ?: 'draft')), $sCtr)
                    . self::strCell("G{$r}", strtoupper($d->resolveContentMode()), $sCtr)
                    . self::strCell("H{$r}", (string) ($d->filename ?: '-'), $sTxt)
                    . self::strCell("I{$r}", (string) ($d->size_label ?: '-'), $sCtr)
                    . self::strCell("J{$r}", $authorInfo, $sTxt)
                    . self::strCell("K{$r}", $docUrl, $sLink)
                    . '</row>';
                $r++;
                $no++;
            }
        }

        $sheetXml = self::wrapWorksheet([6, 22, 16, 32, 12, 14, 10, 24, 12, 24, 46], $rows, $merges, null, $hyperlinks);
        $relsXml = self::worksheetHyperlinkRelsXml($hyperlinks);

        return [$sheetXml, $relsXml];
    }

    private static function wrapWorksheet(array $colWidths, array $rows, array $merges, ?string $autoFilter, array $hyperlinks = []): string
    {
        $colsXml = '<cols>';
        foreach ($colWidths as $i => $w) {
            $idx = $i + 1;
            $colsXml .= '<col min="' . $idx . '" max="' . $idx . '" width="' . $w . '" customWidth="1"/>';
        }
        $colsXml .= '</cols>';

        $mergeXml = '';
        if (! empty($merges)) {
            $mergeXml = '<mergeCells count="' . count($merges) . '">';
            foreach ($merges as $m) {
                $mergeXml .= '<mergeCell ref="' . $m . '"/>';
            }
            $mergeXml .= '</mergeCells>';
        }

        $hyperlinksXml = '';
        if (! empty($hyperlinks)) {
            $hyperlinksXml = '<hyperlinks>';
            foreach ($hyperlinks as $hl) {
                $hyperlinksXml .= '<hyperlink ref="' . $hl['ref'] . '" r:id="' . $hl['rId'] . '" tooltip="Klik untuk membuka dokumen"/>';
            }
            $hyperlinksXml .= '</hyperlinks>';
        }

        $filterXml = $autoFilter ? '<autoFilter ref="' . $autoFilter . '"/>' : '';

        return '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            . '<worksheet xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main" xmlns:r="http://schemas.openxmlformats.org/officeDocument/2006/relationships">'
            . '<sheetViews><sheetView workbookViewId="0"/></sheetViews>'
            . '<sheetFormatPr defaultRowHeight="20"/>'
            . $colsXml
            . '<sheetData>' . implode('', $rows) . '</sheetData>'
            . $filterXml
            . $mergeXml
            . $hyperlinksXml
            . '</worksheet>';
    }

    private static function worksheetHyperlinkRelsXml(array $hyperlinks): ?string
    {
        if (empty($hyperlinks)) {
            return null;
        }

        $rels = '';
        foreach ($hyperlinks as $hl) {
            $rels .= '<Relationship Id="' . $hl['rId'] . '" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/hyperlink" Target="' . self::esc($hl['url']) . '" TargetMode="External"/>';
        }

        return '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            . '<Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships">'
            . $rels
            . '</Relationships>';
    }

    private static function contentTypesXml(): string
    {
        return '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            . '<Types xmlns="http://schemas.openxmlformats.org/package/2006/content-types">'
            . '<Default Extension="rels" ContentType="application/vnd.openxmlformats-package.relationships+xml"/>'
            . '<Default Extension="xml" ContentType="application/xml"/>'
            . '<Override PartName="/xl/workbook.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.sheet.main+xml"/>'
            . '<Override PartName="/xl/styles.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.styles+xml"/>'
            . '<Override PartName="/xl/worksheets/sheet1.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.worksheet+xml"/>'
            . '<Override PartName="/xl/worksheets/sheet2.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.worksheet+xml"/>'
            . '<Override PartName="/xl/worksheets/sheet3.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.worksheet+xml"/>'
            . '</Types>';
    }

    private static function relsXml(): string
    {
        return '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            . '<Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships">'
            . '<Relationship Id="rId1" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/officeDocument" Target="xl/workbook.xml"/>'
            . '</Relationships>';
    }

    private static function workbookXml(): string
    {
        return '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            . '<workbook xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main" xmlns:r="http://schemas.openxmlformats.org/officeDocument/2006/relationships">'
            . '<sheets>'
            . '<sheet name="Project Summary" sheetId="1" r:id="rId1"/>'
            . '<sheet name="Kanban Tasks" sheetId="2" r:id="rId2"/>'
            . '<sheet name="Team &amp; Documents" sheetId="3" r:id="rId3"/>'
            . '</sheets>'
            . '</workbook>';
    }

    private static function workbookRelsXml(): string
    {
        return '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            . '<Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships">'
            . '<Relationship Id="rId1" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/worksheet" Target="worksheets/sheet1.xml"/>'
            . '<Relationship Id="rId2" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/worksheet" Target="worksheets/sheet2.xml"/>'
            . '<Relationship Id="rId3" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/worksheet" Target="worksheets/sheet3.xml"/>'
            . '<Relationship Id="rId4" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/styles" Target="styles.xml"/>'
            . '</Relationships>';
    }

    private static function stylesXml(): string
    {
        return '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            . '<styleSheet xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main">'
            . '<fonts count="6">'
            . '<font><sz val="10"/><name val="Calibri"/></font>'
            . '<font><b/><sz val="13"/><color rgb="FFFFFFFF"/><name val="Calibri"/></font>'
            . '<font><sz val="9"/><color rgb="FF475569"/><name val="Calibri"/></font>'
            . '<font><b/><sz val="10"/><color rgb="FF1E293B"/><name val="Calibri"/></font>'
            . '<font><b/><sz val="10"/><color rgb="FFFFFFFF"/><name val="Calibri"/></font>'
            . '<font><u/><sz val="10"/><color rgb="FF1D4ED8"/><name val="Calibri"/></font>'
            . '</fonts>'
            . '<fills count="6">'
            . '<fill><patternFill patternType="none"/></fill>'
            . '<fill><patternFill patternType="gray125"/></fill>'
            . '<fill><patternFill patternType="solid"><fgColor rgb="FF0F172A"/></patternFill></fill>'
            . '<fill><patternFill patternType="solid"><fgColor rgb="FFF1F5F9"/></patternFill></fill>'
            . '<fill><patternFill patternType="solid"><fgColor rgb="FF1E3A8A"/></patternFill></fill>'
            . '<fill><patternFill patternType="solid"><fgColor rgb="FFF8FAFC"/></patternFill></fill>'
            . '</fills>'
            . '<borders count="2">'
            . '<border><left/><right/><top/><bottom/><diagonal/></border>'
            . '<border>'
            . '<left style="thin"><color rgb="FFCBD5E1"/></left>'
            . '<right style="thin"><color rgb="FFCBD5E1"/></right>'
            . '<top style="thin"><color rgb="FFCBD5E1"/></top>'
            . '<bottom style="thin"><color rgb="FFCBD5E1"/></bottom>'
            . '<diagonal/>'
            . '</border>'
            . '</borders>'
            . '<cellStyleXfs count="1"><xf numFmtId="0" fontId="0" fillId="0" borderId="0"/></cellStyleXfs>'
            . '<cellXfs count="16">'
            // 0: default
            . '<xf numFmtId="0" fontId="0" fillId="0" borderId="0" xfId="0"/>'
            // 1: title banner
            . '<xf numFmtId="0" fontId="1" fillId="2" borderId="0" xfId="0" applyFont="1" applyFill="1" applyAlignment="1"><alignment vertical="center" horizontal="left" indent="1"/></xf>'
            // 2: subtitle banner
            . '<xf numFmtId="0" fontId="2" fillId="3" borderId="1" xfId="0" applyFont="1" applyFill="1" applyBorder="1" applyAlignment="1"><alignment vertical="center" horizontal="left" indent="1"/></xf>'
            // 3: bold label light gray
            . '<xf numFmtId="0" fontId="3" fillId="3" borderId="1" xfId="0" applyFont="1" applyFill="1" applyBorder="1" applyAlignment="1"><alignment vertical="center" horizontal="left"/></xf>'
            // 4: section/table header blue
            . '<xf numFmtId="0" fontId="4" fillId="4" borderId="1" xfId="0" applyFont="1" applyFill="1" applyBorder="1" applyAlignment="1"><alignment vertical="center" horizontal="left"/></xf>'
            // 5: footer total bold
            . '<xf numFmtId="0" fontId="3" fillId="3" borderId="1" xfId="0" applyFont="1" applyFill="1" applyBorder="1" applyAlignment="1"><alignment vertical="center" horizontal="right"/></xf>'
            // 6: text normal
            . '<xf numFmtId="0" fontId="0" fillId="0" borderId="1" xfId="0" applyBorder="1" applyAlignment="1"><alignment vertical="center" horizontal="left"/></xf>'
            // 7: text alt
            . '<xf numFmtId="0" fontId="0" fillId="5" borderId="1" xfId="0" applyFill="1" applyBorder="1" applyAlignment="1"><alignment vertical="center" horizontal="left"/></xf>'
            // 8: num normal
            . '<xf numFmtId="0" fontId="0" fillId="0" borderId="1" xfId="0" applyBorder="1" applyAlignment="1"><alignment vertical="center" horizontal="right"/></xf>'
            // 9: num alt
            . '<xf numFmtId="0" fontId="0" fillId="5" borderId="1" xfId="0" applyFill="1" applyBorder="1" applyAlignment="1"><alignment vertical="center" horizontal="right"/></xf>'
            // 10: wrap text normal
            . '<xf numFmtId="0" fontId="0" fillId="0" borderId="1" xfId="0" applyBorder="1" applyAlignment="1"><alignment vertical="top" horizontal="left" wrapText="1"/></xf>'
            // 11: wrap text alt
            . '<xf numFmtId="0" fontId="0" fillId="5" borderId="1" xfId="0" applyFill="1" applyBorder="1" applyAlignment="1"><alignment vertical="top" horizontal="left" wrapText="1"/></xf>'
            // 12: center normal
            . '<xf numFmtId="0" fontId="0" fillId="0" borderId="1" xfId="0" applyBorder="1" applyAlignment="1"><alignment vertical="center" horizontal="center"/></xf>'
            // 13: center alt
            . '<xf numFmtId="0" fontId="0" fillId="5" borderId="1" xfId="0" applyFill="1" applyBorder="1" applyAlignment="1"><alignment vertical="center" horizontal="center"/></xf>'
            // 14: hyperlink normal
            . '<xf numFmtId="0" fontId="5" fillId="0" borderId="1" xfId="0" applyFont="1" applyBorder="1" applyAlignment="1"><alignment vertical="center" horizontal="left"/></xf>'
            // 15: hyperlink alt
            . '<xf numFmtId="0" fontId="5" fillId="5" borderId="1" xfId="0" applyFont="1" applyFill="1" applyBorder="1" applyAlignment="1"><alignment vertical="center" horizontal="left"/></xf>'
            . '</cellXfs>'
            . '</styleSheet>';
    }
}
