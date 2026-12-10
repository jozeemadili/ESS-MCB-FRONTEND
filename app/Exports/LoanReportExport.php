<?php

namespace App\Exports;

use App\Support\LoanReport;
use Carbon\Carbon;
use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithColumnFormatting;
use Maatwebsite\Excel\Concerns\WithCustomValueBinder;
use Maatwebsite\Excel\Concerns\WithHeadings;
use PhpOffice\PhpSpreadsheet\Cell\Cell;
use PhpOffice\PhpSpreadsheet\Cell\Coordinate;
use PhpOffice\PhpSpreadsheet\Cell\DataType;
use PhpOffice\PhpSpreadsheet\Cell\DefaultValueBinder;
use PhpOffice\PhpSpreadsheet\Shared\Date as ExcelDate;

/**
 * Excel for a loan report, with the same filters and columns as the report on screen. Each column has one kind of
 * value so Excel can sort, filter and add up: amounts are numbers (#,##0.00), dates are real Excel dates, and codes
 * (accounts, phone, vote, branch, loan and application numbers) are always text, keeping leading zeros.
 */
class LoanReportExport extends DefaultValueBinder implements FromArray, WithHeadings, WithColumnFormatting, WithCustomValueBinder, ShouldAutoSize
{
    private const MONEY = '#,##0.00';
    private const DATETIME = 'dd mmm yyyy hh:mm:ss';
    private const DATE = 'dd mmm yyyy';

    /** Columns that are plain whole numbers. */
    private const INTEGER_HEADERS = ['Period', 'New Tenure (months)'];

    private array $headers = [];
    private array $formats = [];

    public function __construct(private string $type = 'all', private ?array $filters = null)
    {
    }

    public function headings(): array
    {
        $this->prepareHeaders();
        return array_merge(['#'], $this->headers);
    }

    public function array(): array
    {
        $filters = $this->filters ?? session('search_filters', []);
        $loans = LoanReport::query($this->type, $filters)->get();
        $columns = LoanReport::columns($this->type);
        $payments = $this->type === 'takeover' ? LoanReport::takeoverPayments($loans) : [];
        $this->headers = array_keys($columns);

        $rows = [];
        $kinds = [];
        foreach ($loans as $i => $loan) {
            $payment = $payments[$loan->ID] ?? null;
            $row = [$i + 1];
            $c = 1;
            foreach ($columns as $header => $value) {
                [$cell, $kind] = $this->convert($header, $value($loan, $payment));
                $row[] = $cell;
                if ($kind !== null) {
                    $kinds[$c][$kind] = true;
                }
                $c++;
            }
            $rows[] = $row;
        }
        // A column gets a number/date format only when every filled cell in it is of that kind
        foreach ($kinds as $c => $set) {
            if (count($set) === 1) {
                $kind = array_key_first($set);
                $format = ['money' => self::MONEY, 'datetime' => self::DATETIME, 'date' => self::DATE, 'int' => '0'][$kind] ?? null;
                if ($format) {
                    $this->formats[Coordinate::stringFromColumnIndex($c + 1)] = $format;
                }
            }
        }
        return $rows;
    }

    public function columnFormats(): array
    {
        return $this->formats;
    }

    /** Value and kind for one cell: money -> float, date -> Excel date, whole numbers for tenure columns, else text. */
    private function convert(string $header, $value): array
    {
        if ($value === null || $value === '') {
            return ['', null];
        }
        $text = trim((string) $value);
        if (preg_match('/^-?[\d,]+\.\d{2}$/', $text)) {
            return [(float) str_replace(',', '', $text), 'money'];
        }
        if (preg_match('/^\d{2} [A-Z][a-z]{2} \d{4} \d{2}:\d{2}:\d{2}$/', $text)) {
            return [ExcelDate::dateTimeToExcel(Carbon::createFromFormat('d M Y H:i:s', $text)), 'datetime'];
        }
        if (preg_match('/^\d{2} [A-Z][a-z]{2} \d{4}$/', $text)) {
            return [ExcelDate::dateTimeToExcel(Carbon::createFromFormat('d M Y', $text)->startOfDay()), 'date'];
        }
        if (in_array($header, self::INTEGER_HEADERS, true) && ctype_digit($text)) {
            return [(int) $text, 'int'];
        }
        return [$text, 'text'];
    }

    private function prepareHeaders(): void
    {
        if (!$this->headers) {
            $this->headers = array_keys(LoanReport::columns($this->type));
        }
    }

    /** Strings are always text (codes keep leading zeros and are not turned into numbers); numbers stay numbers. */
    public function bindValue(Cell $cell, $value)
    {
        if (is_string($value)) {
            $cell->setValueExplicit($value, DataType::TYPE_STRING);
            return true;
        }
        return parent::bindValue($cell, $value);
    }
}
