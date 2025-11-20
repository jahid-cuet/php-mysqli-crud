<?php

class db{
    public $hostname;
    public $username;
    public $password;
    public $db_name;
    public $conn;
    

    public function __construct($hostname,$username,$password,$db_name)
    {
        $this->hostname=$hostname;
        $this->username=$username;
        $this->password=$password;
        $this->db_name=$db_name;

        $this->conn=mysqli_connect($this->hostname,$this->username,$this->password,$this->db_name);

        if(!$this->conn){
            echo mysqli_error($this->conn);
        }
        else{
            echo "connected";
        }
    }


    // insert Data
    public function insert($cat_name,$cat_id){
        $sql="INSERT INTO category(category_name,category_id) VALUES('$cat_name',$cat_id)";
       if(mysqli_query($this->conn,$sql)==TRUE){
        echo "Data Inserted";
       } 
       else{
        echo mysqli_error($this->conn);
       }

    }

    
    // Update Data

    public function update(){
      $sql= "UPDATE category SET 
            category_name='Electronics', 
            category_id= 3 
            WHERE category_id=1 ";
        
       if( mysqli_query($this->conn,$sql)== TRUE){
            echo "Data Updated";
       }
       else{
        echo mysqli_error($this->conn);
       }
       
    }

    // Select Data
    public function select(){
        $sql="SELECT* FROM category";
        $data=mysqli_query($this->conn,$sql);
        $row=mysqli_fetch_array($data);
        echo $row['category_name'];
    }

    //Delete
    public function delete(){
       $sql= "DELETE FROM category 
            WHERE category_id=2 ";
        
       if( mysqli_query($this->conn,$sql)== TRUE){
            echo "Data Deleted";
       }
       else{
        echo mysqli_error($this->conn);
       }
    }
}

$database=new db('localhost','root','','store_db');
// $database->insert('furniture',2);
// $database->update();
// $database->select();
 $database->delete();

?>