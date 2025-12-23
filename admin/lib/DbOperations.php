<?php
class DbOperations {
    var $db_con = array();

    var $_postData = array();

    var $_request = array();

    var $_user = array();

    var $user = array();

    var $breadCrumbLinks = "";

    var $isFriend = false;

    var $rows = 0;

    var $page = 1;

    var $resultsCount = 0;

    var $resultsPerPage = 1;

    var $pagination = false;

    var $first = "<span class='pagination_inactive'>First</span>";

    var $previous = "<span class='pagination_inactive'>Previous</span>";

    var $next = "<span class='pagination_inactive'>Next</span>";

    var $last = "<span class='pagination_inactive'>Last</span>";

    var $orderBy = "";

    var $output = "";

    var $output_file = "";

    var $num = 1;

    var $title = "";

    var $noLayout = false;

    var $layout = "";

    var $message = "";

    var $updateMsg = "";

    var $activeTab = "";

    var $New_Proj_Details  = array();

    var $fullnav = "";


    /*

     * This is the base constructor for the DbOperations class

     * This method is used for connecting to the databae

     */
    function __construct()
    {

        $this->db_con = mysqli_connect(DB_HOST,DB_USER,DB_PASSWORD) or die(mysqli_error($this->db_con));
        mysqli_select_db($this->db_con,DB_NAME) or die(mysqli_error($this->db_con));

    }

    function __destruct()
    {
        if(is_resource($this->db_con))
            {mysqli_close($this->db_con);}
    }





    function _getRequestURI() {

        $requestURI = str_replace(HTTP_BASE, "", $_SERVER['HTTP_REFERER']);

        $this->putSession("REFERER_URI", $requestURI);

    }



    function setUser() {

        $userURL = $this->getSession('USER');

        $this->user = $this->getUserDetailsURI($userURL['vcharValue']);

    }



    /*

     * This method is used to any query on the table

     * It takes the argument the query string and returns

     * true if the query is suceessfully executed and false if not.

     */



    function query($query) {

        if (mysqli_query($this->db_con,$query) or die(mysqli_error()))

            return true;

        else

            return false;

    }



    /*

     * This method is used to get the result for a given query

     * this method is called from selectQuery;

     */



    function getResult($query) {

        $result = mysqli_query($this->db_con,$query) or die(mysqli_error());

        while ($row = mysqli_fetch_array($result)) {

            $data[] = $row;

        }



        if (count($data) == 0) {

            return false;

        }/* else if(count($data)==1){

          return $data[0];

          } */ else {

            return $data;

        }

    }



	/*

	*This method is used to get the associative result array for a given query

	*this method is called from selectAssocQuery;

	*/



	function getAssocResult($query)

	{

		$data='';

		$result = mysqli_query($this->db_con,$query) or die(mysqli_error());

		while($row = mysqli_fetch_assoc($result))

		{

			$data[] = $row;

		}



		if(count($data)==0){

			return false;

		}else{

			return $data;

		}

	}





    /*

     * This method is used to get the result from any given table

     * based on the conditions.

	 * mysqli_fetch_array() - Fetch a result row as an associative array, a numeric array, or both

	 * mysqli_fetch_assoc() - Fetch a result row as an associative array

	 * mysqli_fetch_row() - Get a result row as an enumerated array

     */



    function selectQuery($table, $fields = null, $conditions = null, $fetchtype = null) {





		$condition = $this->getCondition($conditions);

        if ($this->rows)

            $limit = " LIMIT 0, " . $this->rows;

        else

            $limit = "";



		if($fields == '' || $fields == NULL)

		{

			$select = "SELECT * FROM ".$table." ". $condition . " " . $this->orderBy . $limit;

		}

		else

		{

			$fields = $this->getFields($fields);

			$select = "SELECT ".rtrim($fields,',')." FROM ".$table." " . $condition . " " . $this->orderBy . $limit;

		}



       	//echo $select."<br/>";

		if($fetchtype == 'both' || $fetchtype == 'array')

		{

        	$result = $this->getResult($select);

		}

		else

		{

			$result = $this->getAssocResult($select);

		}

        return $result;

    }



    /*

     * This method is used to insert data into a table while

     * data is given as an array of column name and its value.

     */



    function insertQuery($table, $data) {

        $columns = "(";

        $values = "(";

        foreach ($data as $key => $value) {

            $columns .=$key . ",";

            $values .= "'" . $value . "',";

        }

        $columns = substr($columns, 0, (count($columns) - 2)) . ')';

        $values = substr($values, 0, (count($values) - 2)) . ')';



      $insert = "INSERT INTO " . $table . " " . $columns . " VALUES " . $values;

		//echo $insert;

        return $this->query($insert);

    }



    /*

     * This method is used to update table data while

     * data is given as an array of column name and its value.

     */



    function updateQuery($table, $data, $row) {

        $condition = $this->getCondition($row);

        $updates = "SET ";

        foreach ($data as $key => $value) {

            $updates .= $key . "='" . $value . "',";

        }

        $updates = substr($updates, 0, (count($updates) - 2));

        $update = "UPDATE " . $table . " " . $updates . " " . $condition;

        return $this->query($update);

    }



    /*

     * This method is used to delete data from a table while

     * data is given as an array of column name and its value.

     */



    function deleteQuery($table, $row) {

        $condition = $this->getCondition($row);

        $delete = "DELETE FROM " . $table . " " . $condition;

        return $this->query($delete);

    }



    /*

     * This method is used to construct while condition while

     * argument is given with column names and values.

     */



    function getCondition($conditions = null) {

        if ($conditions != null) {

            $condition = "WHERE ";

            foreach ($conditions as $key => $value) {

                $condition .= $key . "='" . $value . "' AND ";

            }

            $condition = substr($condition, 0, (count($condition) - 6));

        } else {

            $condition = "WHERE 1 ";

        }

        return $condition;

    }



    function getCount($table, $conditions = null) {

        $condition = $this->getCondition($conditions);

        $query = "SELECT COUNT(*) FROM " . $table . " " . $condition;

        $result = $this->getResult($query);

        if (isset($result[0]))

            return $result[0][0];

        else

            return 0;

    }



/*    function setPage() {

        if ($this->_postData['GET']['page'])

            $this->page = $this->_postData['GET']['page'];

        else

            $this->page = 1;

    }

*/

    function paginatedQuerySelect($table, $where_condition) {

        $select = "SELECT COUNT(*) FROM " . $table . " " . $where_condition;

        $result = $this->getResult($select);

        $this->resultsCount = $result[0][0];

        if ($this->resultsCount) {

            $this->setPage();

            $limit = "LIMIT " . ($this->page - 1) * $this->resultsPerPage . ", " . $this->resultsPerPage;

            $select = "SELECT * FROM " . $table . " " . $where_condition . " " . $this->orderBy . $limit;

            $result = $this->getResult($select);

            $this->getPageLinks();

            return $result;

        }

    }



    function paginatedSelect($table, $conditions = null) {

        $condition = $this->getCondition($conditions);

        $select = "SELECT COUNT(*) FROM " . $table . " " . $condition;

        $result = $this->getResult($select);

        $this->resultsCount = $result[0][0];

        if ($this->resultsCount) {

            $this->setPage();

            $limit = "LIMIT " . ($this->page - 1) * $this->resultsPerPage . ", " . $this->resultsPerPage;

            $select = "SELECT * FROM " . $table . " " . $condition . " " . $this->orderBy . $limit;

            $result = $this->getResult($select);

            $this->getPageLinks();

            return $result;

        }

    }



    function paginatedResult($data) {

        $result = array();

        $count = count($data);

        for ($i = 0; $i < $count; $i++) {

            if ($i >= ($this->page - 1) * $this->rows && $i < $this->page * $this->rows) {

                $result[] = $data[$i];

            }

        }

        return $result;

    }



    function getPageLinks() {

        $pages = ceil($this->resultsCount / $this->resultsPerPage);

        if ($pages > 1) {

            $this->pagination = true;

        }

        if ($this->page > 1) {

            $this->first = "<a href='?page=1' class='pagination_active'>First</a>";

        }

        if ($this->page > 1) {

            $this->previous = "<a href='?page=" . ($this->page - 1) . "' class='pagination_active'>Previous</a>";

        }

        if ($this->page < $pages) {

            $this->next = "<a href='?page=" . ($this->page + 1) . "' class='pagination_active'>Next</a>";

        }

        if ($this->page < $pages) {

            $this->last = "<a href='?page=" . $pages . "' class='pagination_active'>Last</a>";

        }

    }



    /*

     * This method is used to get the logged in User Details.

     */



    function getUserDetails($user_id = NULL) {

        $rows = array(

            'intUserId' => $user_id

        );

        $result = $this->selectQuery($this->tblUsers, $rows);

        return $result[0];

    }



    function getUserDetailsURI($uri = NULL) {

        $rows = array(

            'vcharURLName' => $uri

        );

        $result = $this->selectQuery($this->tblUsers, $rows);

        return $result[0];

    }



    function checkUser() {

        if (!isset($this->_user['id'])) {

            $this->redirect('Login');

        }

    }



    function checkAllowedUser($user_id, $redirect) {

        $this->checkUser();

        if ($this->_user['intUserId'] != $user_id) {

            $this->redirect($redirect);

        }

    }



    function putSession($key = NULL, $value = NULL) {

        /* $this->orderBy = "";

          if($key){

          $rows = array(

          'vcharSessionId'=>SESSION,

          'vcharKey'=>$key

          );

          $result = $this->selectQuery($this->tblSessionData,$rows);

          if(!isset($result[0]['vcharKey'])){

          $values = array (

          'vcharSessionId'=>SESSION,

          'vcharKey'=>$key,

          'vcharValue'=>$value

          );

          $this->insertQuery($this->tblSessionData,$values);

          }else{

          $updates = array(

          'vcharValue'=>$value

          );

          $this->updateQuery($this->tblSessionData,$updates,$rows);

          }

          } */

    }



    function getSession($key = NULL) {

        if ($key) {

            $rows = array(

                "vcharSessionId" => SESSION,

                "vcharKey" => $key

            );

            $result = $this->selectQuery($this->tblSessionData, $rows);

            if (isset($result[0]['vcharValue'])) {

                return $result[0];

            }

        } else {

            $rows = array(

                "vcharSessionId" => SESSION

            );

            $result = $this->selectQuery($this->tblSessionData, $rows);

            if (isset($result[0]['vcharValue'])) {

                return $result;

            }

        }

    }



    function deleteSession($key = NULL) {

        if ($key) {

            $rows = array(

                "vcharSessionId" => SESSION,

                "vcharKey" => $key

            );

        } else {

            $rows = array(

                "vcharSessionId" => SESSION

            );

        }

        $this->deleteQuery($this->tblSessionData, $rows);

    }



    function setMessage($message = "", $type)

	{

        if($type == 1)

			$_SESSION['msg']['sucess'] = $message;

		else if($type == 2)

			$_SESSION['msg']['error'] = $message;

		else if($type == 3)

			$_SESSION['msg']['inform'] = $message;

    }



    function getMessage() {

        $rows = array(

            "vcharSessionId" => SESSION,

            "vcharKey" => "MESSAGE"

        );

        $result = $this->selectQuery($this->tblSessionData, $rows);

        if (isset($result[0]['vcharValue'])) {

            $this->message = $result[0]['vcharValue'];

            $this->updateMsg = "";

        }

    }



    function getURLString($urlString = NULL) {

        $words = explode(" ", $urlString);

        $wrds = array();

        foreach ($words as $word) {

            $wrds[] = ucfirst($word);

        }

        return implode("", $wrds);

    }



    function getRandomName($name) {

        $words = explode('.', $name);

        return $this->getURLString($words[0]) . '_' . rand(111111, 999999) . "." . $words[1];

    }



    function getDate($dateStr = NULL) {

        if (!$dateStr) {

            $date = date("M/d/Y");

        } else {

            $date_parts = explode(" ", $dateStr);

            $date = explode("-", $date_parts[0]);

            $date = date("M/d/Y", mktime(0, 0, 0, $date[1], $date[2], $date[0]));

        }

        return $date;

    }



    function sendMail($to_email, $to_name, $from_email, $from_name, $subject, $message) {

        require_once('class.phpmailer.php');

        $mail = new PHPMailer();

        $mail->From = $from_email;

        $mail->FromName = $from_name;

        $mail->Subject = $subject;

        $mail->AltBody = "To view the message, please use an HTML compatible email viewer!"; // optional, comment out and test

        $mail->MsgHTML($message);



        $mail->AddAddress($to_email, $to_name);



        if (!$mail->Send()) {

            echo "Mailer Error: " . $mail->ErrorInfo;

        } else {

            echo "Message sent!";

        }

    }



    function moveUploadedFile($files, $file_name, $uploadedFileName, $upload_dir) {

        $maxSize = "1048576"; // 1MB upload size of the file.

        $allowedExtensions = array("jpg", "JPG", "JPEG", "png", "PNG");



        if ($files[$file_name]['size'] > $maxSize) {

            $error = "File size cannot exceed 1MB";

        }

        if (file_exists($upload_dir . $uploadedFileName)) {

            $error = "File with " . $uploadedFileName . " name is already present<br>";

        }

        $extension = pathinfo($files[$file_name]['name']);

        $extension = $extension["extension"];

        foreach ($allowedExtensions as $key => $ext) {

            if (strcasecmp($ext, $extension) == 0) {

                $boolValidExt = true;

                break;

            }

        }

        if ($boolValidExt) {

            if (empty($error)) {

                if (is_uploaded_file($files[$file_name]['tmp_name'])) {

                    move_uploaded_file($files[$file_name]['tmp_name'], UPLOAD_DIR . $upload_dir . $uploadedFileName);

                }

            }

        }

    }



    function unLinkSourceFile($srcFile) {

        unlink($srcFile);

    }



    function uploadImage($srcFile, $resizeFileName, $width, $height) {

        require_once("ImageResizeFactory.php");

        $objResize = ImageResizeFactory::getInstanceOf(UPLOAD_DIR . $srcFile, UPLOAD_DIR . $resizeFileName, $width, $height);

        $objResize->getResizedImage();

        unset($objResize);

    }



    function generateRandomValue() {

        $random = rand(1111111111, 9999999999) . session_id() . rand(1111111111, 9999999999);

        return md5($random);

    }



    function getDateFormat($dtDate) {

        $date_array = explode("-", $dtDate);

        return $date_array[2] . '-' . $date_array[1] . '-' . $date_array[0];

    }



    function getAge($dtDate) {

        $age = date("Y-m-d") - $dtDate;

        return $age;

    }



	function getFields($fields=null)

	{

		$selectfields='';

		if($fields != null)

		{

			foreach($fields as $field)

			{

				$selectfields .= ' '.$field.',';

			}

		}

		else

		{

			$selectfields = ' * ';

		}

		return $selectfields;

	}



    /*

     * This method is used to redirect url to a given link.

     */



    function redirect($url = "") {

        header("Location: " . HTTP_BASE . $url);

    }



	/*

	 * This Function is used to merge the two dimential array;

	 */



	function combine()

	{

	  $keys = array();

	  //$arrs = func_get_args();

	  $args = func_get_args();

	  $arrs = $args[0];

	  foreach ($arrs as $arr)

	  {

		if (is_array($arr))

		{

		  $keys += $arr;

		}

	  }

	  $keys = array_keys($keys);

	  $values = array_pad(array(), count($keys), array());

	  $ret = array_combine($keys, $values);

	  foreach ($arrs as $arr)

	  {

		foreach ($keys as $k)

		{

		  $v = array_key_exists($k, $arr) ? $arr[$k] : '';

		  array_push($ret[$k], $v);

		}

	  }



	  return $ret;

	}





	/***

	 * Get Key Value pair as an array .

	 ***/



	 function getKeyValuePairArray($table, $key, $value, $conditions=null)

	 {

		if($conditions == '' || $conditions == NULL)

		{

			$condition = "WHERE 1 ";

		}

		else

		{

			$condition = $conditions;

		}



		if($fields == '' || $fields == NULL)

		{

			$query = "SELECT * FROM ".$table." ".$condition;

		}

		else

		{

			$fieldstr = $this->getFields($fields);

			$query = "SELECT ".$key.",".$value." FROM ".$table." ".$condition;

		}

		//echo $query."<br />";

		$data=array();

		$result = mysqli_query($this->db_con, $query) or die(mysqli_error());

		while($row = mysqli_fetch_assoc($result))

		{

			$id = $row[$key];

			$data[$id] =  $row[$value];

		}



		if(empty($data))

		{

			return false;

		}else{

			return $data;

		}



	}



	function getGroupByImages($table, $gid)

	{

		$select = "SELECT * FROM ".$table." GROUP BY ". $gid;

		$result = $this->getResult($select);

		return $result;

	}



	function selectCondQuery($table,$fields= null,$conditions=null){

		if($conditions == '' || $conditions == NULL)

		{

			$condition = "WHERE 1 ";

		}

		else

		{

			$condition = $conditions;

		}



		if($this->rows)

			$limit = " LIMIT 0, ".$this->rows;

		else

			$limit = "";

		if($fields == '' || $fields == NULL)

		{

			$select = "SELECT * FROM ".$table." ".$condition;

		}

		else

		{

			$fields = $this->getFields($fields);

			$select = "SELECT ".rtrim($fields,',')." FROM ".$table." ".$condition;

		}

		$result = $this->getResult($select);

		return $result;

	}





	function getMapString($pageRecords)

	{

		$str = '';

		//print_r($pageRecords); exit;

		if(!empty($pageRecords))

		{

			foreach($pageRecords AS $record)

			{

				//print_r($record); echo "<br/>";

				$id = $record['prop_id'];

				if($id != '' || $id != NULL)

				{

					//$query = "SELECT * FROM tbl_map Where prop_id = ". $id ;

					//SELECT prop_id, latitude, longitude, title FROM view_master WHERE prop_id =". $id

					//$query = "SELECT m.map_id, m.prop_id, m.latitude, m.longitude, p.title FROM tbl_map m, tbl_property_masterdata p  WHERE m.prop_id = p.prop_id AND m.prop_id =". $id ;

					$query = "SELECT prop_id, latitude, longitude, title FROM view_master WHERE prop_id =". $id;

					//echo $select."<br/>";

					$result = mysqli_query($this->db_con, $query) or die(mysqli_error());

					// 	map_id 	prop_id 	latitude 	longitude

					while($row = mysqli_fetch_assoc($result))

					{

						if($row['latitude'] != '' &&$row['longitude'] != '')

						{

							//$str .=  "{ 'lat' : '".$row['latitude']."', 'lng' : '".$row['longitude']."', 'description' : '".htmlentities($row['title'],ENT_QUOTES)."', 'url' : 'http://properties.realtyone.in/propDetails/".$row['prop_id']."' }, ";

							$str .=  "{ 'lat' : '".$row['latitude']."', 'lng' : '".$row['longitude']."', 'description' : '".addslashes($row['title'])."', 'url' : '".HTTP_BASE."/propDetails/".$row['prop_id']."' }, ";

						}

					}

				}

			}



		}

		$str = rtrim($str, ', ');

		$mapstring = "[ ".$str." ]";

		return $mapstring;

	}




	//pagenation code



	function setPage()

	{

		if(isset($this->_postData['GET']['page']))

			$this->page = $this->_postData['GET']['page'];

		else

			$this->page = 1;

		if(isset($this->_postData['GET']['rpp']))

			$this->resultsPerPage = $this->_postData['GET']['rpp'];

		else

			$this->resultsPerPage = 10;

	}



	function paginatedSearch($table,$condition=null){

		$select = "SELECT COUNT(DISTINCT(prop_id)) FROM ".$table." ".$condition;

		$this->searchCondition = $condition;

		$result = $this->getResult($select);

		$this->resultsCount = $result[0][0];

		if($this->resultsCount){

			$this->setPage();

			//echo $this->page.'---'.$this->resultsPerPage; //exit;

			$limit = "LIMIT ".($this->page-1)*$this->resultsPerPage.", ".$this->resultsPerPage;

			$select = "SELECT DISTINCT(prop_id) FROM ".$table." ".$condition.$limit;

			//echo $select;

			//$result = $this->getResult($select);

			$result = $this->getAssocResult($select);

			//$this->getPageLinks();

			$reload = '?page=';

			$tpages = ceil($this->resultsCount/$this->resultsPerPage);

			$fullnav = $this->fullNav($reload, $this->page, $tpages, $this->adjacents);

			//echo $fullnav ;

			return $result;

		}

	}



	function fullNav($reload, $page, $tpages, $adjacents)

	{



		$firstlabel = "&laquo;&nbsp;";

		$prevlabel  = "&lsaquo;&nbsp;";

		$nextlabel  = "&nbsp;&rsaquo;";

		$lastlabel  = "&nbsp;&raquo;";



		$this->fullnav = "<div class=\"pagin\">\n";



		// first

		if($page>($adjacents+1)) {

			$this->fullnav.= "<a href=\"" . $reload . "1\">" . $firstlabel . "</a>\n";

		}

		else {

			$this->fullnav.= "<span>" . $firstlabel . "</span>\n";

		}



		// previous

		if($page==1) {

			$this->fullnav.= "<span>" . $prevlabel . "</span>\n";

		}

		elseif($page==2) {

			$this->fullnav.= "<a href=\"" . $reload . "1\">" . $prevlabel . "</a>\n";

		}

		else {

			$this->fullnav.= "<a href=\"" . $reload .($page-1) . "\">" . $prevlabel . "</a>\n";

		}



		// 1 2 3 4 etc

		$pmin = ($page>$adjacents) ? ($page-$adjacents) : 1;

		$pmax = ($page<($tpages-$adjacents)) ? ($page+$adjacents) : $tpages;

		for($i=$pmin; $i<=$pmax; $i++) {

			if($i==$page) {

				$this->fullnav.= "<span class=\"current\">" . $i . "</span>\n";

			}

			elseif($i==1) {

				$this->fullnav.= "<a href=\"" . $reload . "1\">" . $i . "</a>\n";

			}

			else {

				$this->fullnav.= "<a href=\"" . $reload .$i . "\">" . $i . "</a>\n";

			}

		}



		// next

		if($page<$tpages) {

			$this->fullnav.= "<a href=\"" . $reload .($page+1) . "\">" . $nextlabel . "</a>\n";

		}

		else {

			$this->fullnav.= "<span>" . $nextlabel . "</span>\n";

		}



		// last

		if($page<($tpages-$adjacents)) {

			$this->fullnav.= "<a href=\"" . $reload . $tpages . "\">" . $lastlabel . "</a>\n";

		}

		else {

			$this->fullnav.= "<span>" . $lastlabel . "</span>\n";

		}



		$this->fullnav.= "</div>";



		return $this->fullnav;

	}











} // end of the Class function



?>
