<?php

declare(strict_types=1);

namespace App\Exports\Workspace;

use Illuminate\Support\Collection;
use RuntimeException;
use ZipArchive;

/**
 * Generator file Excel (.xlsx) 2-sheet native tanpa dependency eksternal
 * untuk export portofolio daftar proyek pada modul Kanban Project:
 *   Sheet 1: Projects Portfolio (lengkap dengan governance & hyperlink ke Board)
 *   Sheet 2: Summary & Docs Links (ringkasan status/kategori + hyperlink semua dokumen)
 */
class KanbanProjectsListXlsxExport
{
    public static function generate(Collection $projects, array $meta = []): string
    {
        $tmpFile = tempnam(sys_get_temp_dir(), 'ws_prjs_xlsx_');
        if ($tmpFile === false) {
            throw new RuntimeException('Gagal membuat file sementara untuk export Excel daftar proyek.');
        }

        $zip = new ZipArchive();
        if ($zip->open($tmpFile, ZipArchive::CREATE | ZipArchive::OVERWRITE) !== true) {
            @unlink($tmpFile);
            throw new RuntimeException('Gagal membuka arsip XLSX.');
        }

        [$sheet1Xml, $sheet1RelsXml] = self::projectsSheetXml($projects, $meta);
        [$sheet2Xml, $sheet2RelsXml] = self::summaryAndDocsSheetXml($projects, $meta);

        $zip->addFromString('[Content_Types].xml', self::contentTypesXml());
        $zip->addFromString('_rels/.rels', self::relsXml());
        $zip->addFromString('xl/workbook.xml', self::workbookXml());
        $zip->addFromString('xl/_rels/workbook.xml.rels', self::workbookRelsXml());
        $zip->addFromString('xl/styles.xml', self::stylesXml());
        $zip->addFromString('xl/worksheets/sheet1.xml', $sheet1Xml);
        if ($sheet1RelsXml !== null) {
            $zip->addFromString('xl/worksheets/_rels/sheet1.xml.rels', $sheet1RelsXml);
        }
        $zip->addFromString('xl/worksheets/sheet2.xml', $sheet2Xml);
        if ($sheet2RelsXml !== null) {
            $zip->addFromString('xl/worksheets/_rels/sheet2.xml.rels', $sheet2RelsXml);
        }

        $zip->close();

        return $tmpFile;
    }

    private static function esc(string $value): string
    {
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

    /**
     * @return array{0: string, 1: ?string}
     */
    private static function projectsSheetXml(Collection $projects, array $meta): array
    {
        $generatedAt = (string) ($meta['generated_at'] ?? now()->format('d M Y H:i:s'));
        $search = trim((string) ($meta['search'] ?? ''));
        $status = trim((string) ($meta['status'] ?? ''));
        $priority = trim((string) ($meta['priority'] ?? ''));

        $colCount = 20;
        $rows = [];
        $hyperlinks = [];

        $subLine = "Generated: {$generatedAt}   |   Total Proyek: {$projects->count()}"
            . ($search !== '' ? "   |   Pencarian: \"{$search}\"" : '')
            . ($status !== '' && $status !== 'all' ? "   |   Status: {$status}" : '')
            . ($priority !== '' && $priority !== 'all' ? "   |   Prioritas: {$priority}" : '');

        $rows[] = self::bannerRow(1, $colCount, 'KANBAN PROJECTS PORTFOLIO & GOVERNANCE REPORT', 1, 30);
        $rows[] = self::bannerRow(2, $colCount, $subLine, 2, 20);
        $rows[] = '<row r="3" ht="10" customHeight="1"/>';

        $headers = [
            'No',
            'Code',
            'Type / Category',
            'System / Project Name',
            'Domain',
            'PIC DEV (Lead)',
            'Affected Team',
            'PIC USER',
            'Workaround',
            'Action Plan',
            'Priority',
            'Dev Status',
            'Progress (%)',
            'Tasks (Done/Total)',
            'Start Date',
            'Target / Due Date',
            'Historical Data',
            'Note / Description',
            'Docs',
            'Link Kanban Board',
        ];

        $hCells = '';
        foreach ($headers as $idx => $h) {
            $hCells .= self::strCell(self::colLetter($idx + 1) . '4', $h, 4);
        }
        $rows[] = '<row r="4" ht="26" customHeight="1">' . $hCells . '</row>';

        $r = 5;
        $no = 1;
        $totalTasks = 0;
        $totalDone = 0;
        $totalDocs = 0;
        $sumProgress = 0;

        foreach ($projects as $p) {
            $isAlt = ($no % 2) === 0;
            $sTxt = $isAlt ? 7 : 6;
            $sWrap = $isAlt ? 11 : 10;
            $sNum = $isAlt ? 9 : 8;
            $sCtr = $isAlt ? 13 : 12;
            $sLink = $isAlt ? 15 : 14;

            $tTotal = (int) ($p->tasks_count ?? 0);
            $tDone = (int) ($p->done_tasks_count ?? 0);
            $dCount = (int) ($p->documents_count ?? ($p->relationLoaded('documents') ? $p->documents->count() : 0));
            $prog = (int) ($p->progress ?? 0);

            $totalTasks += $tTotal;
            $totalDone += $tDone;
            $totalDocs += $dCount;
            $sumProgress += $prog;

            $boardUrl = route('workspace.kanban-task', ['project_id' => $p->id]);
            $rId = 'rId' . (count($hyperlinks) + 1);
            $hyperlinks[] = [
                'ref' => "T{$r}",
                'rId' => $rId,
                'url' => $boardUrl,
            ];

            $rows[] = '<row r="' . $r . '" ht="24" customHeight="1">'
                . self::numCell("A{$r}", $no, $sCtr)
                . self::strCell("B{$r}", (string) ($p->code ?? '-'), $sCtr)
                . self::strCell("C{$r}", (string) ($p->category ?: '-'), $sTxt)
                . self::strCell("D{$r}", (string) ($p->title ?? '-'), $sWrap)
                . self::strCell("E{$r}", (string) ($p->domain ?: '-'), $sTxt)
                . self::strCell("F{$r}", (string) ($p->lead?->name ?? '-'), $sTxt)
                . self::strCell("G{$r}", (string) ($p->affected_team ?: '-'), $sWrap)
                . self::strCell("H{$r}", (string) ($p->pic_user ?: '-'), $sTxt)
                . self::strCell("I{$r}", (string) ($p->workaround ?: '-'), $sWrap)
                . self::strCell("J{$r}", (string) ($p->action_plan ?: '-'), $sWrap)
                . self::strCell("K{$r}", (string) ($p->priority ?: 'Normal'), $sCtr)
                . self::strCell("L{$r}", strtoupper((string) ($p->status ?: 'todo')), $sCtr)
                . self::numCell("M{$r}", $prog, $sNum)
                . self::strCell("N{$r}", "{$tDone}/{$tTotal}", $sCtr)
                . self::strCell("O{$r}", $p->start_date ? $p->start_date->format('Y-m-d') : '-', $sCtr)
                . self::strCell("P{$r}", $p->due_date ? $p->due_date->format('Y-m-d') : '-', $sCtr)
                . self::strCell("Q{$r}", (string) ($p->historical_data ?: '-'), $sWrap)
                . self::strCell("R{$r}", (string) ($p->description ?: '-'), $sWrap)
                . self::numCell("S{$r}", $dCount, $sNum)
                . self::strCell("T{$r}", $boardUrl, $sLink)
                . '</row>';

            $r++;
            $no++;
        }

        if ($projects->isEmpty()) {
            $rows[] = '<row r="5" ht="24" customHeight="1">'
                . self::strCell('A5', 'Belum ada proyek sesuai filter.', 6)
                . '</row>';
            $merges = ['A1:T1', 'A2:T2', 'A5:T5'];
            $autoFilter = null;
        } else {
            $avgProg = round($sumProgress / max(1, $projects->count()), 1);
            $rows[] = '<row r="' . $r . '" ht="24" customHeight="1">'
                . self::strCell("A{$r}", '', 5)
                . self::strCell("B{$r}", 'TOTAL', 5)
                . self::strCell("C{$r}", $projects->count() . ' Proyek', 5)
                . self::strCell("D{$r}", '', 5)
                . self::strCell("E{$r}", '', 5)
                . self::strCell("F{$r}", '', 5)
                . self::strCell("G{$r}", '', 5)
                . self::strCell("H{$r}", '', 5)
                . self::strCell("I{$r}", '', 5)
                . self::strCell("J{$r}", '', 5)
                . self::strCell("K{$r}", '', 5)
                . self::strCell("L{$r}", 'Avg Progress', 5)
                . self::numCell("M{$r}", $avgProg, 5)
                . self::strCell("N{$r}", "{$totalDone}/{$totalTasks}", 5)
                . self::strCell("O{$r}", '', 5)
                . self::strCell("P{$r}", '', 5)
                . self::strCell("Q{$r}", '', 5)
                . self::strCell("R{$r}", 'Total Docs', 5)
                . self::numCell("S{$r}", $totalDocs, 5)
                . self::strCell("T{$r}", '', 5)
                . '</row>';
            $merges = ['A1:T1', 'A2:T2'];
            $autoFilter = 'A4:T' . ($r - 1);
        }

        $colWidths = [6, 15, 20, 34, 20, 20, 28, 18, 32, 32, 12, 14, 13, 16, 13, 15, 28, 38, 8, 44];
        $sheetXml = self::wrapWorksheet($colWidths, $rows, $merges, $autoFilter, $hyperlinks);
        $relsXml = self::worksheetHyperlinkRelsXml($hyperlinks);

        return [$sheetXml, $relsXml];
    }

    /**
     * @return array{0: string, 1: ?string}
     */
    private static function summaryAndDocsSheetXml(Collection $projects, array $meta): array
    {
        $generatedAt = (string) ($meta['generated_at'] ?? now()->format('d M Y H:i:s'));
        $colCount = 9;
        $rows = [];
        $merges = ['A1:I1', 'A2:I2', 'A4:I4'];
        $hyperlinks = [];

        $rows[] = self::bannerRow(1, $colCount, 'RINGKASAN PORTOFOLIO & LINK DOKUMENTASI PROYEK', 1, 30);
        $rows[] = self::bannerRow(2, $colCount, "Generated: {$generatedAt}   |   Total Proyek: {$projects->count()}", 2, 20);
        $rows[] = '<row r="3" ht="10" customHeight="1"/>';

        // Section A: Distribusi per Kategori / Type
        $rows[] = self::bannerRow(4, $colCount, 'A. RINGKASAN PER KATEGORI / TYPE', 4, 24);
        $catHeaders = ['No', 'Kategori / Type', 'Jumlah Proyek', 'To Do', 'In Progress', 'Review', 'Completed', 'Avg Progress (%)', 'Total Tasks'];
        $chCells = '';
        foreach ($catHeaders as $idx => $h) {
            $chCells .= self::strCell(self::colLetter($idx + 1) . '5', $h, 3);
        }
        $rows[] = '<row r="5" ht="22" customHeight="1">' . $chCells . '</row>';

        $groupedCats = $projects
            ->groupBy(fn ($p) => trim((string) ($p->category ?: 'General')))
            ->sortKeys();

        $r = 6;
        $no = 1;
        foreach ($groupedCats as $catName => $items) {
            $isAlt = ($no % 2) === 0;
            $sTxt = $isAlt ? 7 : 6;
            $sNum = $isAlt ? 9 : 8;
            $sCtr = $isAlt ? 13 : 12;

            $cnt = $items->count();
            $todo = $items->where('status', 'todo')->count();
            $inProg = $items->where('status', 'in-progress')->count();
            $rev = $items->where('status', 'review')->count();
            $done = $items->where('status', 'completed')->count();
            $avgP = round((float) $items->avg('progress'), 1);
            $tSum = (int) $items->sum('tasks_count');

            $rows[] = '<row r="' . $r . '" ht="21" customHeight="1">'
                . self::numCell("A{$r}", $no, $sCtr)
                . self::strCell("B{$r}", (string) $catName, $sTxt)
                . self::numCell("C{$r}", $cnt, $sNum)
                . self::numCell("D{$r}", $todo, $sNum)
                . self::numCell("E{$r}", $inProg, $sNum)
                . self::numCell("F{$r}", $rev, $sNum)
                . self::numCell("G{$r}", $done, $sNum)
                . self::numCell("H{$r}", $avgP, $sNum)
                . self::numCell("I{$r}", $tSum, $sNum)
                . '</row>';
            $r++;
            $no++;
        }

        $rows[] = '<row r="' . $r . '" ht="14" customHeight="1"/>';
        $r++;

        // Section B: All Documents with Clickable Links
        $rows[] = self::bannerRow($r, $colCount, 'B. DAFTAR DOKUMENTASI PROYEK (CLICKABLE LINKS)', 4, 24);
        $merges[] = "A{$r}:I{$r}";
        $r++;

        $docHeaders = ['No', 'Project Code', 'Project Name', 'Doc Code', 'Tipe', 'Judul Dokumen', 'Versi', 'Status', 'Link Dokumen'];
        $dhCells = '';
        foreach ($docHeaders as $idx => $h) {
            $dhCells .= self::strCell(self::colLetter($idx + 1) . $r, $h, 3);
        }
        $rows[] = '<row r="' . $r . '" ht="22" customHeight="1">' . $dhCells . '</row>';
        $r++;

        $docNo = 1;
        foreach ($projects as $p) {
            $docs = $p->relationLoaded('documents') ? $p->documents : collect();
            foreach ($docs as $d) {
                $isAlt = ($docNo % 2) === 0;
                $sTxt = $isAlt ? 7 : 6;
                $sCtr = $isAlt ? 13 : 12;
                $sLink = $isAlt ? 15 : 14;

                $docUrl = route('workspace.documentation.documents.show', ['document' => $d->id]);
                $rId = 'rId' . (count($hyperlinks) + 1);
                $hyperlinks[] = [
                    'ref' => "I{$r}",
                    'rId' => $rId,
                    'url' => $docUrl,
                ];

                $rows[] = '<row r="' . $r . '" ht="21" customHeight="1">'
                    . self::numCell("A{$r}", $docNo, $sCtr)
                    . self::strCell("B{$r}", (string) ($p->code ?? '-'), $sCtr)
                    . self::strCell("C{$r}", (string) ($p->title ?? '-'), $sTxt)
                    . self::strCell("D{$r}", (string) ($d->doc_code ?: ('DOC-' . $d->id)), $sCtr)
                    . self::strCell("E{$r}", strtoupper($d->resolveDocTypeSlug()), $sCtr)
                    . self::strCell("F{$r}", (string) ($d->title ?? '-'), $sTxt)
                    . self::strCell("G{$r}", (string) ($d->latest_version ?: 'v1.0'), $sCtr)
                    . self::strCell("H{$r}", strtoupper((string) ($d->status ?: 'draft')), $sCtr)
                    . self::strCell("I{$r}", $docUrl, $sLink)
                    . '</row>';
                $r++;
                $docNo++;
            }
        }

        if ($docNo === 1) {
            $rows[] = '<row r="' . $r . '" ht="22" customHeight="1">'
                . self::strCell("A{$r}", 'Belum ada dokumentasi terdaftar pada proyek-proyek yang dipilih.', 6)
                . '</row>';
            $merges[] = "A{$r}:I{$r}";
        }

        $sheetXml = self::wrapWorksheet([6, 18, 30, 16, 12, 30, 10, 12, 46], $rows, $merges, null, $hyperlinks);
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
                $hyperlinksXml .= '<hyperlink ref="' . $hl['ref'] . '" r:id="' . $hl['rId'] . '" tooltip="Klik untuk membuka"/>';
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
            . '<sheet name="Projects Portfolio" sheetId="1" r:id="rId1"/>'
            . '<sheet name="Summary &amp; Docs" sheetId="2" r:id="rId2"/>'
            . '</sheets>'
            . '</workbook>';
    }

    private static function workbookRelsXml(): string
    {
        return '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            . '<Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships">'
            . '<Relationship Id="rId1" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/worksheet" Target="worksheets/sheet1.xml"/>'
            . '<Relationship Id="rId2" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/worksheet" Target="worksheets/sheet2.xml"/>'
            . '<Relationship Id="rId3" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/styles" Target="styles.xml"/>'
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
            . '<xf numFmtId="0" fontId="0" fillId="0" borderId="0" xfId="0"/>'
            . '<xf numFmtId="0" fontId="1" fillId="2" borderId="0" xfId="0" applyFont="1" applyFill="1" applyAlignment="1"><alignment vertical="center" horizontal="left" indent="1"/></xf>'
            . '<xf numFmtId="0" fontId="2" fillId="3" borderId="1" xfId="0" applyFont="1" applyFill="1" applyBorder="1" applyAlignment="1"><alignment vertical="center" horizontal="left" indent="1"/></xf>'
            . '<xf numFmtId="0" fontId="3" fillId="3" borderId="1" xfId="0" applyFont="1" applyFill="1" applyBorder="1" applyAlignment="1"><alignment vertical="center" horizontal="left"/></xf>'
            . '<xf numFmtId="0" fontId="4" fillId="4" borderId="1" xfId="0" applyFont="1" applyFill="1" applyBorder="1" applyAlignment="1"><alignment vertical="center" horizontal="left"/></xf>'
            . '<xf numFmtId="0" fontId="3" fillId="3" borderId="1" xfId="0" applyFont="1" applyFill="1" applyBorder="1" applyAlignment="1"><alignment vertical="center" horizontal="right"/></xf>'
            . '<xf numFmtId="0" fontId="0" fillId="0" borderId="1" xfId="0" applyBorder="1" applyAlignment="1"><alignment vertical="center" horizontal="left"/></xf>'
            . '<xf numFmtId="0" fontId="0" fillId="5" borderId="1" xfId="0" applyFill="1" applyBorder="1" applyAlignment="1"><alignment vertical="center" horizontal="left"/></xf>'
            . '<xf numFmtId="0" fontId="0" fillId="0" borderId="1" xfId="0" applyBorder="1" applyAlignment="1"><alignment vertical="center" horizontal="right"/></xf>'
            . '<xf numFmtId="0" fontId="0" fillId="5" borderId="1" xfId="0" applyFill="1" applyBorder="1" applyAlignment="1"><alignment vertical="center" horizontal="right"/></xf>'
            . '<xf numFmtId="0" fontId="0" fillId="0" borderId="1" xfId="0" applyBorder="1" applyAlignment="1"><alignment vertical="top" horizontal="left" wrapText="1"/></xf>'
            . '<xf numFmtId="0" fontId="0" fillId="5" borderId="1" xfId="0" applyFill="1" applyBorder="1" applyAlignment="1"><alignment vertical="top" horizontal="left" wrapText="1"/></xf>'
            . '<xf numFmtId="0" fontId="0" fillId="0" borderId="1" xfId="0" applyBorder="1" applyAlignment="1"><alignment vertical="center" horizontal="center"/></xf>'
            . '<xf numFmtId="0" fontId="0" fillId="5" borderId="1" xfId="0" applyFill="1" applyBorder="1" applyAlignment="1"><alignment vertical="center" horizontal="center"/></xf>'
            . '<xf numFmtId="0" fontId="5" fillId="0" borderId="1" xfId="0" applyFont="1" applyBorder="1" applyAlignment="1"><alignment vertical="center" horizontal="left"/></xf>'
            . '<xf numFmtId="0" fontId="5" fillId="5" borderId="1" xfId="0" applyFont="1" applyFill="1" applyBorder="1" applyAlignment="1"><alignment vertical="center" horizontal="left"/></xf>'
            . '</cellXfs>'
            . '</styleSheet>';
    }
}
