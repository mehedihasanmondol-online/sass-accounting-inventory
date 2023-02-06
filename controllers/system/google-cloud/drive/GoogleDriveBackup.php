<?php
/**
 * Created by PhpStorm.
 * User: bizca
 * Date: 7/11/2021
 * Time: 1:29 PM
 */


class GoogleDriveBackup
{
    public $file_name = "digitcare_database_backup.sql";
    public function __construct()
    {

    }

    public function upload(){

        $debugger = new Debugger();
        try{
            set_time_limit(0);
            $other_instance = new other();
            $backup = $other_instance->main_database_backup();

            if (!$backup['status']){
                $debugger->merge_issues_from_other($backup);
                return $debugger;
            }
            $client = (new CloudAuthorization($other_instance->assistant->crud->connection))->get_client();
            $client->setAccessToken($_SESSION['access_token']);

            // 2. Get the Drive service
            $service = new Google_Service_Drive($client);

// 3. Create the file metadata
            $fileMetadata = new Google_Service_Drive_DriveFile(array(
                'name' => $this->file_name
            ));


// 4. Upload the file to Google Drive
            $file = $service->files->create($fileMetadata, array(
                'data' => file_get_contents($backup['file_url']),
                'mimeType' => "application/sql",
                'uploadType' => 'multipart',
                'fields' => 'id'
            ));
            

            $debugger->data = $file->id;
            $debugger->status = 1;
            $debugger->add_message("Database uploaded in drive successfully");
        }catch (Exception $exception){
            $debugger->add_error($exception->getMessage());
        }



        return $debugger;
    }







}