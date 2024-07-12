<?php


use Symfony\Component\Filesystem\Filesystem;

class FileStorage
{
    private $file;
    private $filesystem;

    public function __construct($filePath="")
    {
        $this->file = $filePath;

        if (!$filePath){
            $this->file = __DIR__."/../../uploads/machine-controller/".(new StringAction())->clear_unwanted_character((new Client())->main_domain())."_data.json";
        }
        $this->filesystem = new Filesystem();

        if (!$this->filesystem->exists($this->file)) {
            $this->filesystem->dumpFile($this->file, json_encode([]));
        }

    }

    public function create($data)
    {
        $records = $this->read();
        $records[] = $data;
        $this->write($records);
    }

    public function create_or_update($data)
    {
        $records = $this->read();
        $found = false;

        foreach ($records as $index => $record) {
            if ($record == $data) {
                $records[$index] = $data; // Update existing record
                $found = true;
                break;
            }
        }

        if (!$found) {
            $records[] = $data; // Create new record
        }

        $this->write($records);
    }



    public function read()
    {
        $json = file_get_contents($this->file);
        return json_decode($json, true);
    }

    public function update($index, $data)
    {
        $records = $this->read();
        if (isset($records[$index])) {
            $records[$index] = $data;
            $this->write($records);
        }
    }

    public function delete($index)
    {
        $records = $this->read();
        if (isset($records[$index])) {
            array_splice($records, $index, 1);
            $this->write($records);
        }
    }

    private function write($records)
    {
        $this->filesystem->dumpFile($this->file, json_encode($records, JSON_PRETTY_PRINT));
    }
}
