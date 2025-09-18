<?php 
namespace App\Modules\RealEstateManagment\Libraries;

use CodeIgniter\Config\Services;
/**
 * Exenstion File Encrypt_query Class
 * this library use to encrypt query string/id
 */
		
class QueryEncrypt {
    private $iv_size;
    private $iv;
    private $key;
    private $encrypted_str_length = 43;
    /**
    * Constructor
    *
    * Initialize member variables
    * 
    * @param	void	
    * @return	void
    */
    public function __construct()
    {
        $request= Services::request();
        $this->iv_size = 16;//mcrypt_get_iv_size(MCRYPT_RIJNDAEL_128, MCRYPT_MODE_CBC);
        $this->iv = random_bytes($this->iv_size);// mcrypt_create_iv($this->iv_size, MCRYPT_RAND);
        /* use encryption_key set in config file */
        $this->key = config('Encryption')->key;  //hash('sha256', "secret", true);
        $this->encrypted_str_length = strlen($this->encryptQuery("0"));
    }
    /**
    * uses PHP openssl_encrypt() function to encrypt the query
    * 
    * @param	$query      string	 query to encrypt
    * @param	$key        string	 Key for encryption
    * @param	$iv         string
    * @return	$encrypted_query    string
    */
    private function encryptOpenssl($query, $key, $iv)
    {
        $encryptedQuery = openssl_encrypt($query, 'AES-256-CTR', $key, OPENSSL_RAW_DATA, $iv);
        return $iv . $encryptedQuery;
    }
    /**
    * uses PHP openssl_decrypt() function to decrypt the encrypted query
    * 
    * @param	$encrypted_query    string   encrypted query to decrypt
    * @param	$key                string   Key for decryption
    * @return	$decrypted_query    string
    */
   
    private function decryptOpenssl($encryptedQuery, $key)
    {
        $iv_size = openssl_cipher_iv_length('AES-256-CTR');
        $iv = substr($encryptedQuery, 0, $iv_size);
        $encryptedQuery = substr($encryptedQuery, $iv_size);

        return openssl_decrypt($encryptedQuery, 'AES-256-CTR', $key, OPENSSL_RAW_DATA, $iv);
    }
    /**
    * uses PHP base64_encode() function to encrypt the query encrypted with openssl_encrypt(),
    * trims right side equal (=) sign from string getting by base64_encode() function
    * replace the '+' and '/' by '-' and '_' respectively.
    * 
    * @param	$query              string    query to encrypt
    * @return	$encrypted_query    string
    */
    
    public function encryptQuery($query)
    {
        if ($query !== "") {
            $encryptedQuery = rtrim(strtr(base64_encode($this->encryptOpenssl($query, $this->key, $this->iv)), '+/', '-_'), '=');
            return $encryptedQuery;
        }

        return false;
    }
    /**
    * uses PHP base64_decode() function to decrypt the query encrypted with openssl_encrypt(),
    * pads right side equal (=) sign to string getting by base64_decode() function
    * replace the  '-' and '_' by '+' and '/' respectively.
    * 
    * @param	$encrypted_query    string	 query to decrypt
    * @return	$decrypted_query    string
     */
    public function decryptQuery($encryptedQuery) {
        helper("url");
        if(!empty($encryptedQuery) && strlen($encryptedQuery) >= $this->encrypted_str_length) {
        // if($encryptedQuery != "") {
             $decrypted_query = $this->decryptOpenssl(base64_decode(str_pad(strtr($encryptedQuery, '-_', '+/'), strlen($encryptedQuery) % 4, '=', STR_PAD_RIGHT)),$this->key);
          
            return $decrypted_query;
        }
        $err_message = 'We could not recognize your request, kindly <a href="'.  base_url("manage_event") .'">Click here</a> to view the list of events.';
        show_error($err_message, '', 'Invalid Page Reference');
    }
    
}
