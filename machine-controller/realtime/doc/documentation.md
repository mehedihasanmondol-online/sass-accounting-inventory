**Fingerprint attendance system (fas)**

api status codes:
1. 500 = Access denied
2. 501 = Invalid api key
3. 502 = Unfilled information
4. 503 = Server error
5. 100 = Unknown error
6. 504 = Undefined demand
7. 505 = Reply json format data not correct.
8. 200 = Success
9. 506 = Empty data
10. 507 = Processing error


Required parameter when you request 
a) api_key = string b) demand = string

Request result format

`{
    status_code: 200,
    messages:[],
    errors:[],
    result:array or boolean or object,
}`

***Requirement of api request demand keys***
1. socket_reply 
    keys => [
        0 => {
            key => "json_data",
            data_type => "json"
            encode => "json"
            hint => follow the finger print sdk data format
        }
    ]
    
    success_return => true
    fail_return => false
    
    
1. get_data 
    keys => [
        0 => {
            
        }
    
    
    ]
    
    
    


