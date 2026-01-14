<?php

namespace App\Modules\System\Services;

use Rap2hpoutre\FastExcel\FastExcel;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Str;

class ExportImportService
{
    /**
     * Export data to a file (XLSX, CSV, PDF).
     *
     * @param iterable|callable $data Data to export (Collection, Array, or Generator)
     * @param string $filename The filename (e.g., 'users.xlsx' or 'report.pdf')
     * @param string $view For PDF: The blade view to render
     * @param callable|null $callback For Excel/CSV: Optional row formatting callback
     * @return \Symfony\Component\HttpFoundation\StreamedResponse|\Illuminate\Http\Response|string
     */
    public function export($data, string $filename, string $view = null, ?callable $callback = null)
    {
        $this->configureTempDir();

        // If data is a generator callback, execute it
        $iterableData = is_callable($data) ? $data() : $data;

        $extension = strtolower(pathinfo($filename, PATHINFO_EXTENSION));

        if ($extension === 'pdf') {
            if (!$view) {
                throw new \Exception("A Blade view is required for PDF export.");
            }
            // For PDF, we usually need the full collection, strict streaming isn't easy with DomPDF
            // If $iterableData is a generator, we must collect it (Warning: Memory heavy for PDF)
            $arrayData = is_array($iterableData) || $iterableData instanceof \Illuminate\Support\Collection
                ? $iterableData
                : iterator_to_array($iterableData);

            $pdf = Pdf::loadView($view, ['data' => $arrayData]);
            return $pdf->download($filename);
        }

        // For Excel/CSV (Handled automatically by FastExcel based on extension)
        $fastExcel = new FastExcel($iterableData);
        $fastExcel->configureOptionsUsing(function ($options) {
            if (method_exists($options, 'setTempFolder')) {
                $options->setTempFolder(storage_path('app/temp'));
            }
        });

        return $fastExcel->download($filename, $callback);
    }

    /**
     * Import large files efficiently using streaming.
     * Supports XLSX, CSV, ODS automatically.
     *
     * @param string $path Absolute path to the file
     * @param callable $callback Function to process each row
     * @return void
     */
    public function import(string $path, callable $callback): void
    {
        $this->configureTempDir(); // Keep this for environment safety

        $fastExcel = new FastExcel();
        $fastExcel->configureOptionsUsing(function ($options) {
            if (method_exists($options, 'setTempFolder')) {
                $options->setTempFolder(storage_path('app/temp'));
            }
        });

        $fastExcel->import($path, function ($line) use ($callback) {
            $callback($line);
        });
    }

    /**
     * Import entire file to Collection (Small files only).
     */
    public function importCollection(string $path)
    {
        $this->configureTempDir();
        $fastExcel = new FastExcel();
        $fastExcel->configureOptionsUsing(function ($options) {
            if (method_exists($options, 'setTempFolder')) {
                $options->setTempFolder(storage_path('app/temp'));
            }
        });
        return $fastExcel->import($path);
    }

    /**
     * Configure temporary directory for libraries (DomPDF, OpenSpout)
     * to avoid "Permission denied" errors on Windows system temp folders.
     */
    private function configureTempDir(): void
    {
        $path = storage_path('app/temp');
        if (!file_exists($path)) {
            mkdir($path, 0777, true);
        }

        // Force PHP and libraries to use our writable temp dir
        ini_set('sys_temp_dir', $path);
        putenv("TMPDIR=$path");
        putenv("TEMP=$path");
        putenv("TMP=$path");
    }
}
