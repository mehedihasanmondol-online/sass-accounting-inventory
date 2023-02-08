<?php
/**
 * Created by PhpStorm.
 * User: bizca
 * Date: 7/11/2021
 * Time: 1:29 PM
 */


class GoogleDriveBackup
{
    public $file_name = "database_backup.sql";
    public $folder_name = "digitCare";
    public function __construct()
    {
        $this->file_name = (new Client())->main_domain().".sql";

    }

    public function findFolder($service,$folderName)
    {

        if (!$folderName) {
            return null;
        }

        /** @var Google_Service_Drive_DriveFile[] $files */
        $response = $service->files->listFiles([
            'fields' => 'files(id,name)',
            'q' => "name='$folderName' and mimeType='application/vnd.google-apps.folder'"
        ]);

        if (count($response->getFiles())) {
            return $response->getFiles()[0]['id'];
        }
        else{
            $fileMetadata = new Google_Service_Drive_DriveFile(array(
                'name' => $folderName,
                'mimeType' => 'application/vnd.google-apps.folder'

            ));
            $file = $service->files->create($fileMetadata, array(
                'fields' => 'id'
            ));

            return $file->id;

        }

    }

    /**
     * @param string $filepathToUpload
     * @param string $parentFolderId the parent folder id to use, see findFolder().
     * @throws Exception
     * @see https://developers.google.com/drive/api/v3/reference/files/create
     */
    public function upload_file($client,$service,$filepathToUpload, $parentFolderId,$file_id="")
    {
        try {
            $optParams = [];

            if ($parentFolderId and !$file_id) {
                $optParams['parents'] = [$parentFolderId];
            }

            $file = new Google_Service_Drive_DriveFile($optParams);
            $file->setName($this->file_name);

            $chunkSizeBytes = 1 * 1024 * 1024;

            $client->setDefer(true);

            if (!$file_id){
                $request = $service->files->create($file);
            }
            else{
                $request = $service->files->update($file_id,$file);
            }


            // Create a media file upload to represent our upload process.
            $media = new Google\Http\MediaFileUpload(
                $client,
                $request,
                "application/sql",
                null,
                true,
                $chunkSizeBytes
            );
            $media->setFileSize(filesize($filepathToUpload));

            // Upload the various chunks. $status will be false until the process is
            // complete.
            $status = false;
            $handle = fopen($filepathToUpload, "rb");
            while (!$status && !feof($handle))
            {
                $chunk = $this->readFileChunck($handle, $chunkSizeBytes);
                $status = $media->nextChunk($chunk);
            }

            // The final value of $status will be the data from the API for the object
            /** @var Google_Service_Drive_DriveFile $fileUploaded */
            $fileUploaded = false;
            if ($status != false) {
                $fileUploaded = $status;
            }

            fclose($handle);

        } catch (Exception $e) {
            throw new Exception($e->getMessage());
        } finally {
            $client->setDefer(false);
        }
    }

    /**
     * @param $handle
     * @param $chunkSize
     * @return string
     * @see https://github.com/googleapis/google-api-php-client/blob/master/examples/large-file-upload.php#L133
     */
    private function readFileChunck($handle, $chunkSize)
    {
        $byteCount = 0;
        $giantChunk = "";
        while (!feof($handle)) {
            // fread will never return more than 8192 bytes if the stream is read buffered and it does not represent a plain file
            $chunk = fread($handle, 8192);
            $byteCount += strlen($chunk);
            $giantChunk .= $chunk;
            if ($byteCount >= $chunkSize)
            {
                return $giantChunk;
            }
        }
        return $giantChunk;
    }

    public function upload(){

        $debugger = new Debugger();
        try{
            $other_instance = new other();
            $backup = $other_instance->main_database_backup();

            if (!$backup['status']){
                $debugger->merge_issues_from_other($backup);
                return $debugger;
            }

            $cloud_auth = new CloudAuthorization($other_instance->assistant->crud->connection);
            $client = $cloud_auth->get_client();
            $cloud_auth->authorization("database_backup",(new Client())->main_domain(),true);
            if (isset($_SESSION['access_token'])){
                $client->setAccessToken($_SESSION['access_token']);
                // 2. Get the Drive service
                $service = new Google_Service_Drive($client);


                // 3. Create the file metadata


                // 4. Upload the file to Google Drive
                $response = $service->files->listFiles(array(
                    'q' => "name='$this->file_name'",
                    'spaces' => 'drive',
                    'fields' => 'files(id, name)',
                ));

                $backup_file = (new ArrayAction())->query_in_array($response->getFiles(),array("name" => $this->file_name));



                if ($backup_file){
                    $this->upload_file($client,$service,$backup['file_url'],"",$backup_file['id']);
                }
                else{
                    $this->upload_file($client,$service,$backup['file_url'],$this->findFolder($service,$this->folder_name));
                }

                unlink($backup['file_url']);


//                $debugger->data = $file->id;
                $debugger->status = 1;
                $debugger->add_message("Database uploaded in drive successfully");
            }
            else{
                $debugger->add_message('Not authorized');
            }


        }catch (Exception $exception){
            $debugger->add_error($exception->getMessage());
        }



        return $debugger;
    }







}