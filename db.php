<?php
	function connectDB()
	{
		$config = parse_ini_file("/local/my_web_files/kmhibbel/finalProj/db.ini"); 
		$dbh = new PDO($config['dsn'], $config['username'], $config['password']);
		$dbh->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
		return $dbh;
	}

	function authenticate($user, $passwd) {
		try {
			$dbh = connectDB();
			$hashed = hash('sha256', $passwd); //Use PHP's hash function, same as sha2()
			$statement = $dbh->prepare("SELECT count(*) FROM Customer ".
						"where username = :username and password = :password");
			$statement->bindParam(":username", $user);
			$statement->bindParam(":password", $hashed);
			$result = $statement->execute();
			$row=$statement->fetch();
			$dbh=null;

			return $row[0];
		}catch (PDOException $e) {
			print "Error!" . $e->getMessage() . "<br/>";
			die();
		}
	}

	function get_accounts($user)
	{
		//connect to database
		//retrieve the data and display
		try {
			$dbh = connectDB();
			$statement = $dbh->prepare("SELECT account_no, balance FROM lab8_accounts where username =
						:username ");
			$statement->bindParam(":username", $user);
			$statement->execute();
			return $statement->fetchAll();
			$dbh = null;
		} catch (PDOException $e) {
			print "Error!" . $e->getMessage() . "<br/>";
			die();
		}
	};

	/*
	function transfer($from, $to, $amount, $user)
		{
		try {
			$dbh = connectDB();
			$dbh->beginTransaction();
			// check if there are enough balance in the from account
			$statement = $dbh->prepare("select balance from lab8_accounts where account_no=:from ");
			$statement->bindParam(":from", $from);
			$result = $statement->execute();
			$row = $statement->fetch();
			// if the from account exists
			if ($row) {
				$currentBalance = $row[0];
				if ($currentBalance < $amount) {
					$dbh->rollBack();
					$dbh = null;
					return "Not enough balance in $from";
				}
			} else {
				$dbh->rollBack();
				$dbh = null;
				return "Account $from does not exist";
			}
			// withdraw the money from the source account
			$statement = $dbh->prepare("update lab8_accounts set balance = balance - :amount " .
					"where account_no=:from");
			$statement->bindParam(":from", $from);
			$statement->bindParam(":amount", $amount);
			$statement->execute();
			//find the rowcount that has been updated
			$rowCount = $statement->rowCount();
			if ($rowCount != 1) {
				$dbh->rollback();
				return "Something is not right because the total number of rows that will be affected is " . $rowCount;
			}

			// withdraw the money from the source account
			$statement = $dbh->prepare("update lab8_accounts set balance = balance + :amount " .
					"where account_no=:to");
			$statement->bindParam(":to", $to);
			$statement->bindParam(":amount", $amount);
			$statement->execute();
			//find the rowcount that has been updated
			$rowCount = $statement->rowCount();
			if ($rowCount != 1) {
				$dbh->rollback();
				return "Something is not right because the total number of rows that will be affected is " . $rowCount;
			}
			
			$dbh->commit();
			return "Money has been transfered successfully";
		} catch (Exception $e) {
			$dbh->rollBack();
			echo "Failed: " . $e->getMessage();
		}
	}
	*/

	function unique_user($username) {

	}
?>