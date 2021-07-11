<?php
class MysqlTransaction {

    public $connection;
    public $status = 0;
    function __construct($call_back)
    {
        $connection_obj = new Connection();
        $this->connection = $connection_obj->connection;

        $this->connection->beginTransaction();
        $call_back($this);
    }

    function __destruct()
    {
        // TODO: Implement __destruct() method.
        // যদি সব ডাটা ঠিক মত এন্টী হয় তাহলে commit অথবা rollback করতে হবে।
        if ($this->status){
            $this->connection->commit();
        }
        else{
            $this->connection->rollBack();
        }
    }
}

?>