<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;

class DB_up extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'import:zipcodes 
    {megyek : Path to megyek.csv} 
    {iranyitoszamok : Path to iranyitoszamok.csv}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Uploads the database from files';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $megyekPath = $this->argument('megyek');
        $zipPath = $this->argument('iranyitoszamok');

        if (!File::exists($megyekPath) || !File::exists($zipPath)) {
            $this->error('One or both CSV files do not exist.');
            return 1;
        }

        // Ensure tables exist
        $this->createTablesIfNotExists();

        DB::beginTransaction();

        try {
            // Import counties (megyek)
            $this->importMegyek($megyekPath);

            // Import zip codes (iranyitoszamok)
            $this->importIranyitoszamok($zipPath);

            DB::commit();
            $this->info('Import completed successfully.');
        } catch (\Throwable $e) {
            DB::rollBack();
            $this->error('Error during import: ' . $e->getMessage());
            return 1;
        }

        return 0;
    }

    protected function createTablesIfNotExists()
    {
        // Create `megyek` table
        DB::statement("
            CREATE TABLE IF NOT EXISTS megyek (
                id INT PRIMARY KEY,
                nev VARCHAR(255) NOT NULL
            )
        ");

        // Create `iranyitoszamok` table
        DB::statement("
            CREATE TABLE IF NOT EXISTS iranyitoszamok (
                iranyitoszam INT,
                telepules VARCHAR(255) NOT NULL,
                megye_id INT,
                FOREIGN KEY (megye_id) REFERENCES megyek(id)
                    ON DELETE SET NULL ON UPDATE CASCADE
            )
        ");
    }

    protected function importMegyek(string $path)
    {
        $this->info("Importing megyek from: $path");
    
        $handle = fopen($path, 'r');
        if (!$handle) {
            $this->error("Failed to open $path");
            return;
        }
    
        $rowIndex = 0;
        while (($row = fgetcsv($handle)) !== false) {
            $rowIndex++;
    
            // Strip UTF-8 BOM if present
            $row[0] = preg_replace('/^\xEF\xBB\xBF/', '', $row[0]);
    
            if (count($row) < 2) {
                $this->warn("Skipping row $rowIndex: invalid format.");
                continue;
            }
    
            $id = (int) trim($row[0]);
            $name = trim($row[1]);
    
            if ($id === 0) {
                $this->warn("Row $rowIndex: ID is 0 (possibly BOM issue). Raw value: '{$row[0]}'");
                continue;
            }
    
            DB::table('megyek')->updateOrInsert(
                ['id' => $id],
                ['nev' => $name]
            );
        }
    
        fclose($handle);
        $this->info("Megyek import complete.");
    }
    protected function importIranyitoszamok(string $path)
    {
        $this->info("Importing iranyitoszamok from: $path");
    
        $handle = fopen($path, 'r');
        if (!$handle) {
            $this->error("Failed to open $path");
            return;
        }
    
        $rowIndex = 0;
        while (($row = fgetcsv($handle)) !== false) {
            $rowIndex++;
    
            if (count($row) < 3) {
                $this->warn("Skipping row $rowIndex: invalid format.");
                continue;
            }
    
            // Remove BOM from first column (zip code)
            $row[0] = preg_replace('/^\xEF\xBB\xBF/', '', $row[0]);
    
            $zip = (int) trim($row[0]);
            $city = trim($row[1]);
            $megyeId = (int) trim($row[2]);
    
            // Debug log for first row
            if ($rowIndex === 1) {
                $this->line("First row: zip={$row[0]}, city={$row[1]}, megye_id={$row[2]}");
            }
    
            if ($zip === 0 || $megyeId === 0) {
                $this->warn("Skipping row $rowIndex: zip or megye_id is 0. Raw: " . json_encode($row));
                continue;
            }
    
            if (!DB::table('megyek')->where('id', $megyeId)->exists()) {
                $this->warn("Skipping row $rowIndex: megye_id $megyeId not found.");
                continue;
            }
    
            DB::table('iranyitoszamok')->insert([
                'iranyitoszam' => $zip,
                'telepules' => $city,
                'megye_id' => $megyeId
            ]);
        }
    
        fclose($handle);
        $this->info("Iranyitoszamok import complete.");
    }

}
