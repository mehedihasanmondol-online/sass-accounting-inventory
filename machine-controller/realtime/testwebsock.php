#!/usr/bin/env php
<?php
require_once __DIR__.'/../../define.php';
require_once PROJECT_ROOT . "controllers/packages/vendor/autoload.php";
require_once(__DIR__.'/websockets.php');
require_once(__DIR__.'/MachineRequestHandler.php');


class echoServer extends WebSocketServer {

  function __construct($addr, $port, $bufferLength) {
    parent::__construct($addr, $port, $bufferLength);
    $this->userClass = 'MyUser';
  }

  //protected $maxBufferSize = 1048576; //1MB... overkill for an echo server, but potentially plausible for other applications.
  protected function domain(){
      return (new Client())->main_domain();
  }
  protected function process ($user, $message) {
      $encoded_message = $message;
      $json_data = json_decode($message,true);
//
//      print_r($json_data);
      if (isset($json_data['cmd'])){
//          $this->stdout("******************************start***************************************");
          $this->stdout($json_data['cmd']." of ".$json_data['sn']);

          $result = (new MachineRequestHandler())->reply($json_data)->conclusion();

          $response = array();


          if (isset($result['status_code'])){
              $status_code = $result['status_code'];
              if ($status_code == 200){
                  $response = array(
                      "ret" => $json_data['cmd'],
                      "result" => true,
                      "cloudtime" => $result['time'],
                  );
//                  $this->stdout("Success ".$json_data['cmd']);
              }
              else{
                  $response = array(
                      "ret" => $json_data['cmd'],
                      "result" => false,
                      "reason" => 1,
                  );
                  if ($result['errors']){
                      $this->stdout("---::Errors::---");
                      $this->stdout(join("\n",$result['errors']));
                  }
                  if ($result['messages']){
                      $this->stdout("---::Messages::---");
                      $this->stdout(join("\n",$result['messages']));
                  }
                  $this->stdout("Fasle response");
                  $this->stdout("Failed status code \n\n");

              }
          }
          else{
              $response = array(
                  "ret" => $json_data['cmd'],
                  "result" => false,
                  "reason" => 1,
              );
              $this->stdout("Fasle response");
              $this->stdout("status code not found");
          }
//          $this->stdout("*******************************end**************************************");

          $this->send($user,json_encode($response));
      }
      else{
          $this->disconnect($user->socket);
      }

  }
  
  protected function connected ($user) {
    // Do nothing: This is just an echo server, there's no need to track the user.
    // However, if we did care about the users, we would probably have a cookie to
    // parse at this step, would be looking them up in permanent storage, etc.
  }
  
  protected function closed ($user) {
    // Do nothing: This is where cleanup would go, in case the user had any sort of
    // open files or other objects associated with them.  This runs after the socket 
    // has been closed, so there is no need to clean up the socket itself here.
  }

}

$echo = new echoServer("0.0.0.0","7788",1048576);

try {
  $echo->run();
}
catch (Exception $e) {
  $echo->stdout($e->getMessage());
}
