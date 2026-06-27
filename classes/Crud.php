<?php
  /**
   *
   */
  require_once 'DbConfig.php';

  class Crud extends DbConfig {


    public function Read($TableName, $Condition) {

      // filter query with WHERE operator

      if ($Condition == "") {

        $Condition = "1";
        
      }

      // used to select catagories

      $sql = "SELECT * FROM ".$TableName." WHERE ".$Condition;

      // echo $TableName;

      $stmt = $this->connect()->prepare($sql);

      $stmtExec = $stmt -> execute();

      if ($stmtExec) {

        $Data = $stmt -> fetchAll(PDO:: FETCH_ASSOC);

        return $Data;

      } else {

        echo "An Error Occured.";

      }

    }


    public function Create($Data, $TableName) {

      $message = "";

      $implodeColumns = implode(', ', array_keys($Data));

      $implodePlaceholder = implode(', :', array_keys($Data));

      $sql = "INSERT INTO `". $TableName ."` ($implodeColumns) VALUES (:".$implodePlaceholder.")";

      $stmt = $this -> connect() -> prepare($sql);

              foreach ($Data as $key => $value) {

                $stmt -> bindValue(':'.$key, $value);

              }

              $stmtExec = $stmt -> execute();

                if ($stmtExec) {

                  $message = "Data Added Successfully";

                  return $message;

                } else {

                      $message = "Failed";
          
                      return $message;
          
                    }

        }

    // }

    public function SelectOne($TableName, $Condition) {

      $message = "";

      $stmt = "SELECT * FROM ".$TableName." WHERE ".$Condition;;

      $sql = $this -> connect() -> prepare($stmt);

      if ($sql -> execute()) {

        $Data = $sql -> fetchAll(PDO:: FETCH_ASSOC);

        return $Data;

      } else {

        $message = "Error Fetching Data";

        return $message;

      }

    }


    public function Update($TableName, $Fields, $Condition) {

      $message = "";

      $st = "";

      $counter = 1;

      $total_fields = count($Fields);

      foreach ($Fields as $key => $value) {
        
        if ($counter === $total_fields) {
          
          $set = "$key = :".$key;

          $st = $st.$set;

        } else {

          $set = "$key = :".$key.", ";

          $st = $st.$set;

          $counter++;

        }

      }

      $stmt = "";

      $stmt .= "UPDATE ".$TableName;

      $stmt .= " SET ".$st;

      $stmt .= " WHERE ".$Condition;

      $sql = $this -> connect() -> prepare($stmt);

      foreach ($Fields as $key => $value) {
        
        $sql -> bindValue(":".$key, $value);

      }

      if ($sql -> execute()) {

        $message = "Data Updated";

        return $message;

      } else {

        $message = "Error Updating Data";

        return $message;
        
      }

    }

    public function Delete($TableName, $Condition) {

      $message = "";

      $sql = "DELETE FROM `$TableName`";

      $sql .= " WHERE ".$Condition;

      $stmt = $this -> connect() -> prepare($sql);

      if ($stmt -> execute()) {

        $message = "Deleted";

        return $message;

      } else {

        $message = "Error Deleting Data";

        return $message;
        
      }
      
    }

    public function Count($TableName, $Condition) {

      $message = "";

      $sql = "SELECT * FROM `$TableName`";

      $sql .= " WHERE ".$Condition;

      $stmt = $this -> connect() -> prepare($sql);

      if ($stmt -> execute()) {

          $returnCount = $stmt -> rowCount();

          $message = $returnCount;

          return $message;

      } else {

        $message = "Error";

        return $message;
        
      }

    }
    public function escape_string($string) {
          
            return $this->connect()->quote($string);
        }
        public function resizeImage($file, $maxSizeKB = 250, $targetDir = 'uploads/') {
      
        if (!isset($file['tmp_name']) || !is_uploaded_file($file['tmp_name'])) {
            return "No valid file uploaded.";
        }

        $imageInfo = getimagesize($file['tmp_name']);
        if (!$imageInfo) {
        
            $mime = mime_content_type($file['tmp_name']);
            if (!$mime) {
                return "Invalid image file.";
            }
        } else {
            $mime = $imageInfo['mime'];
        }

        // Debug: Output MIME type for troubleshooting
        // echo "Detected MIME Type: " . $mime;

        $width = $imageInfo[0];
        $height = $imageInfo[1];

        $targetFile = $targetDir . md5(time()) . basename($file['name']);

        switch ($mime) {
            case 'image/jpeg': 
            case 'image/jpg':
                $image = imagecreatefromjpeg($file['tmp_name']);
                break;
            case 'image/png':
                $image = imagecreatefrompng($file['tmp_name']);
                break;
            case 'image/gif':
                $image = imagecreatefromgif($file['tmp_name']);
                break;
            default:
                return "Unsupported image type.";
        }

        $scalingFactor = min(1, sqrt($maxSizeKB * 1024 / filesize($file['tmp_name'])));
        $newWidth = $width * $scalingFactor;
        $newHeight = $height * $scalingFactor;

        $newImage = imagecreatetruecolor($newWidth, $newHeight);
        imagecopyresampled($newImage, $image, 0, 0, 0, 0, $newWidth, $newHeight, $width, $height);


        switch ($mime) {
            case 'image/jpeg':
            case 'image/jpg':
                imagejpeg($newImage, $targetFile, 90);
                break;
            case 'image/png':
                imagepng($newImage, $targetFile, 8);
                break;
            case 'image/gif':
                imagegif($newImage, $targetFile);
                break;
        }

        imagedestroy($image);
        imagedestroy($newImage);

        if (file_exists($targetFile)) {
            return $targetFile;  
        } else {
            return "Error saving the resized image.";
        }
    }
  // INFINITE LOAD
    public function SelectInfiniteLoad($TableName, $Condition = "") {
        if (empty($Condition)) {
            $Condition = "1";
        }

        $sql = "SELECT * FROM " . $TableName . " WHERE " . $Condition;

        try {

            $stmt = $this->connect()->prepare($sql);
            $stmt->execute();

           
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
           
            return "Error: " . $e->getMessage();
        }
    }
   
// INFINITE LOAD

    // lastInsertId
    public function CreateWithId($data, $table)
    {
        $this->error = ""; // reset previous error

        $columns = implode(",", array_keys($data));
        $placeholders = ":" . implode(",:", array_keys($data));

        $sql = "INSERT INTO `$table` ($columns) VALUES ($placeholders)";
        $con = $this->connect();  // use ONE connection
        $stmt = $con->prepare($sql);

        foreach ($data as $key => $value) {
            $stmt->bindValue(":$key", $value);
        }

        try {
            if ($stmt->execute()) {
                return $con->lastInsertId();  
            }
        } catch (PDOException $e) {
            $this->error = $e->getMessage();  
            return false;
        }

        return false;
    }

// lastInsertId



  }
?>
