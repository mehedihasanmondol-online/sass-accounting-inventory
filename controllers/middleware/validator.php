<?php
    use Rakit\Validation\Validator;
    use Rakit\Validation\Rule;
    class DataValidator{
        function validate($rules = [],$messages = [], $methods = false){

            $validate_object = new stdClass();
            $validate_object->status = true;
            $validate_object->messages = [];
            $data_methods = $_REQUEST + $_FILES;
            if ($methods){
                $data_methods = $methods;
            }
            $validator = new Validator($messages);
            try{
                $validator->addValidator('positive_number', new positiveNumber());
                $validator->addValidator('greater_than', new greaterThan());
                $validator->addValidator('less_than', new lessThan());
                $validator->setValidator('integer', new CustomInteger());
            }catch (Exception $exception){
                $validate_object->status = false;
                $validate_object->messages = [$exception->getMessage()];
            }

//            echo "<pre>";
//            print_r($data_methods);
            $validation = $validator->validate($data_methods, $rules);

            if ($validation->fails()) {
                // handling errors
                $errors = $validation->errors();
                $error_list = $errors->all();
                $validate_object->status = false;
                $validate_object->messages = $error_list;
            }
            return $validate_object;
        }
    }
    class positiveNumber extends Rule
    {
        protected $message = "The :attribute must be positive number";

        public function check($value): bool
        {
            if (!$value){
                return true;
            }

            // true for valid, false for invalid
            return $value >= 0;
        }
    }

    class CustomInteger extends Rule
    {
        protected $message = "The :attribute must be integer";

        public function check($value): bool
        {
            $match = preg_match('/\D/',$value);
            if (!$match){
                $value = intval($value);

            }

            return filter_var($value, FILTER_VALIDATE_INT) !== false;
        }
    }


    class greaterThan extends Rule
    {
        /** @var string */
        protected $message = "The :attribute must be greater than :greater_than";

        /** @var array */
        protected $fillableParams = ['greater_than'];

        /**
         * Check the $value is valid
         *
         * @param mixed $value
         * @return bool
         */
        public function check($value): bool
        {
            $result = true;
            $this->requireParameters($this->fillableParams);

            $conditional_value = $this->parameter('greater_than');

            if ($value <= $conditional_value) {
                $result = false;
            }

            return $result;
        }
    }
    class lessThan extends Rule
    {
        /** @var string */
        protected $message = "The :attribute must be less than :less_than";

        /** @var array */
        protected $fillableParams = ['less_than'];

        /**
         * Check the $value is valid
         *
         * @param mixed $value
         * @return bool
         */
        public function check($value): bool
        {
            $result = true;
            $this->requireParameters($this->fillableParams);

            $conditional_value = $this->parameter('less_than');
            if ($value >= $conditional_value) {
                $result = false;
            }

            return $result;
        }
    }