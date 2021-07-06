<?php
class MysqlTransaction {

    public $connection;
    public $transaction_status = 0;
    function __construct($call_back)
    {
        try {
            $connection_obj = new Connection();
            $this->connection = $connection_obj->connection;

            $this->connection->beginTransaction();
            $call_back($this);
        } catch (PDOException $e) {
        }
    }

    function __destruct()
    {
        // TODO: Implement __destruct() method.
        // যদি সব ডাটা ঠিক মত এন্টী হয় তাহলে commit অথবা rollback করতে হবে।
        if ($this->transaction_status){
            $this->connection->commit();
        }
        else{
            $this->connection->rollBack();
        }
    }
}

?>