<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use PhpOffice\PhpSpreadsheet\IOFactory;

class EmployeeImportController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'file' => ['required', 'file', 'mimes:xlsx,xls,csv', 'max:5120'],
        ]);

        
        // 1. Read the file
        try {
            $file = $request->file('file');
            $extension = strtolower($file->getClientOriginalExtension());

            if ($extension === 'csv') {
                $reader = IOFactory::createReader('Csv');
                $reader->setDelimiter(',');
                $reader->setEnclosure('"');
                $reader->setInputEncoding('UTF-8');
            } else {
                $reader = IOFactory::createReaderForFile(
                    $file->getRealPath()
                );
            }

            $spreadsheet = $reader->load($file->getRealPath());

            $sheet = $spreadsheet->getActiveSheet();
            $rows = $sheet->toArray(null, true, true, false);

        } catch (\Throwable $e) {
            \Log::error('Employee import failed: ' . $e->getMessage());

            return back()->withErrors([
                'file' => 'The file could not be read: ' . $e->getMessage()
            ]);
        }


        // 2. Locate the required columns from the header row
        $header = array_map(
            fn ($h) => mb_strtolower(trim(ltrim((string) $h, "\xEF\xBB\xBF"))),
            array_shift($rows)
        );

        $columns = [];
        $missing = [];
        foreach (array_merge(['matricule'], array_keys(Employee::INDICATORS)) as $name) {
            $index = array_search($name, $header, true);
            $index === false ? $missing[] = $name : $columns[$name] = $index;
        }

        if ($missing) {
            return back()->withErrors([
                'file' => 'Missing column(s): ' . implode(', ', $missing) . '. The first row must contain matricule, productivity, safety, quality, compliance.',
            ]);
        }

        // 3. Update existing employees matched by matricule
        $employees = Employee::all()->keyBy(fn ($e) => mb_strtolower($e->matricule));
        $updated   = 0;
        $errors    = [];

        DB::transaction(function () use ($rows, $columns, $employees, &$updated, &$errors) {
            foreach ($rows as $i => $row) {
                $line = $i + 2; // header is line 1

                if (collect($row)->every(fn ($c) => trim((string) $c) === '')) {
                    continue; // blank row
                }

                $matricule = $this->cleanMatricule($row[$columns['matricule']] ?? '');

                if ($matricule === '') {
                    $errors[] = "Row {$line}: matricule is empty.";
                    continue;
                }

                $employee = $employees->get(mb_strtolower($matricule));
                if (! $employee) {
                    $errors[] = "Row {$line}: matricule \"{$matricule}\" not found.";
                    continue;
                }

                $values = [];
                foreach (Employee::INDICATORS as $key => $label) {
                    $raw = str_replace([',', '%', ' '], ['.', '', ''], trim((string) ($row[$columns[$key]] ?? '')));

                    if ($raw === '' || ! is_numeric($raw) || $raw < 0 || $raw > 100) {
                        $errors[] = "Row {$line} ({$matricule}): {$label} must be a number between 0 and 100.";
                        continue 2; // skip the whole row
                    }

                    $values[$key] = (int) round((float) $raw);
                }

                $employee->update($values);
                $updated++;
            }
        });

        $redirect = redirect()->route('employees.index');

        if ($updated > 0) {
            $redirect->with('success', "{$updated} employee(s) updated from the file.");
        } elseif (! $errors) {
            $errors[] = 'No data rows were found in the file.';
        }

        return $redirect->with('import_errors', $errors);
    }

    /** Excel may return 12345 as 12345.0; normalise to a clean string. */
    private function cleanMatricule(mixed $value): string
    {
        if (is_float($value) && floor($value) == $value) {
            $value = (int) $value;
        }

        return trim((string) $value);
    }
}
