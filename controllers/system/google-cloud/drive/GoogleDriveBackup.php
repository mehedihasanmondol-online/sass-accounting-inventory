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
//                (new ExecutionPrintAssistant())->print_array($response->getFiles());
//                return $debugger;
                $backup_file = (new ArrayAction())->query_in_array($response->getFiles(),array("name" => $this->file_name));
                if ($backup_file){
                    $fileMetadata = new Google_Service_Drive_DriveFile(array(
                        'name' => $this->file_name,

                    ));
                    $file = $service->files->update($backup_file['id'],$fileMetadata, array(
                        'data' => file_get_contents($backup['file_url']),
                        'mimeType' => "application/sql",
                        'uploadType' => 'multipart',
                        'fields' => 'id'
                    ));
                }
                else{
                    $fileMetadata = new Google_Service_Drive_DriveFile(array(
                        'name' => $this->file_name,
                        'parents' => array($this->findFolder($service,$this->folder_name))

                    ));
                    $file = $service->files->create($fileMetadata, array(
                        'data' => file_get_contents($backup['file_url']),
                        'mimeType' => "application/sql",
                        'uploadType' => 'multipart',
                        'fields' => 'id'
                    ));
                }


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