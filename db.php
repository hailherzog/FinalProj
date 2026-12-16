<?php
	function connectDB()
	{
		$config = parse_ini_file("/local/my_web_files/kmhibbel/finalProj/db.ini"); 
		$dbh = new PDO($config['dsn'], $config['username'], $config['password']);
		$dbh->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
		return $dbh;
	}

	function authenticate($user, $passwd, $employee) {
		try {
			$dbh = connectDB();
			$hashed = hash('sha256', $passwd); //Use PHP's hash function, same as sha2()
			if ($employee) {
				echo "checking employee";
				$statement = $dbh->prepare("SELECT count(*) FROM Employee ".
						"where username = :username and password = :password");
				$statement->bindParam(":username", $user);
				$statement->bindParam(":password", $hashed);
				$result = $statement->execute();
				$row=$statement->fetch();
				$dbh=null;
				return $row[0];
			} else {
				$statement = $dbh->prepare("SELECT count(*) FROM Customer ".
						"where username = :username and password = :password");
				$statement->bindParam(":username", $user);
				$statement->bindParam(":password", $hashed);
				$result = $statement->execute();
				$row=$statement->fetch();
				$dbh=null;
				return $row[0];
			}
		}catch (PDOException $e) {
			print "Error!" . $e->getMessage() . "<br/>";
			die();
		}
	}

	function get_cust_id($username) {
		$dbh = connectDB();
		$statement = $dbh->prepare("SELECT customer_id FROM Customer where username = :username");
		$statement->bindParam(":username", $username);
		$result = $statement->execute();
		$row=$statement->fetch();
		$dbh=null;
		return $row[0];
	}

	function get_ids(){
		try{
			$dbh = connectDB();
			$statement = $dbh-> prepare("SELECT product_id FROM Product");
			$statement->execute();
			$dbh = null;
			return $statement->fetchAll(PDO::FETCH_COLUMN);
			
			
		} catch (PDOException $e) {
			print "Error!" . $e->getMessage() . "<br/>";
			die();
		}
	}
	function get_products($product_id)
	{
		//connect to database
		//retrieve the data and display
		try {
			$dbh = connectDB();
			$statement = $dbh->prepare("SELECT product_id, name, category, price, stock_quantity, advised_threshold, status, image, description FROM Product where product_id =
						:product_id ");
			$statement->bindParam(':product_id', $product_id);
			$statement->execute();
			return $statement->fetch(PDO::FETCH_ASSOC);
			$dbh = null;
		} catch (PDOException $e) {
			print "Error! " . $e->getMessage() . "<br/>";
			die();
		}
	}

	function update_products($product_id, $new_price){
		try{
			$dbh = connectDB();
				$statement = $dbh->prepare("UPDATE Product SET price = :new_price where product_id = :product_id ");
				$statement->bindParam(':product_id', $product_id);
				$statement->bindParam(':new_price', $new_price);
				$statement->execute();
				return $statement->rowCount() > 0;
				
		} catch (PDOException $e) {
			print "Error! " . $e->getMessage() . "<br/>";
			print"<pre>" . $e->getTraceAsString() . "</pre>";
			die();
		} finally {
			$dbh = null;
		}
	}

	function update_stock($product_id, $new_stock){
		try{
			$dbh = connectDB();
				$statement = $dbh->prepare("UPDATE Product SET stock_quantity = :new_stock where product_id = :product_id ");
				$statement->bindParam(':product_id', $product_id);
				$statement->bindParam(':new_stock', $new_stock);
				$statement->execute();
				return $statement->fetch(PDO::FETCH_ASSOC);
				$dbh = null;
		} catch (PDOException $e) {
			print "Error! " . $e->getMessage() . "<br/>";
			die();
		}
	}

	function get_categories(){
		try{
			$dbh = connectDB();
			$statement = $dbh-> prepare("SELECT name FROM Category");
			$statement->execute();
			$dbh = null;
			return $statement->fetchAll(PDO::FETCH_COLUMN);
		} catch (PDOException $e) {
			print "Error!" . $e->getMessage() . "<br/>";
			die();
		}
	}

	function get_cart($customer_id) {

	}

	function add_to_cart($customer_id, $product_id) {
		
	}

	function get_orders($customer_id) {
		$dbh = connectDB();
		$statement = $dbh->prepare('SELECT Orders.order_id, order_status, quantity_ordered, total_order_dollars, order_date 
									FROM Orders INNER JOIN Ordered ON Orders.order_id = Ordered.order_id
									WHERE customer_id = :customer_id');
		$statement->bindParam(':customer_id', $customer_id);
		$statement->execute();
		$dbh = null;
		return $statement->fetchAll(PDO::FETCH_ASSOC);
	}

	function get_ordered_products($order_id) {
		try {
			$dbh = connectDB();
			$statement = $dbh->prepare("SELECT DISTINCT p.product_id, p.name, ot.price, ot.quantity
										FROM Order_tracking ot
										INNER JOIN Change_data cd ON ot.history_id = cd.history_id
										INNER JOIN Product p ON cd.product_id = p.product_id
										WHERE ot.order_id = :order_id;");
			$statement->bindParam(':order_id', $order_id);
			$statement->execute();
			return $statement->fetchAll(PDO::FETCH_ASSOC);
			$dbh = null;
		} catch (PDOException $e) {
			print "Error! " . $e->getMessage() . "<br/>";
			die();
		}
	}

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
		try {
			$dbh = connectDB();
			$statement = $dbh->prepare('SELECT 1 FROM Customer WHERE username = :username LIMIT 1');
			$statement->bindParam(":username", $username);
			$statement->execute();

			if($statement->fetchColumn()) {
				echo "<p style='color:red'>Username is already taken. Please select a new one.</p>";
				return 0;
			} else {
				return 1;
			}
		} catch (PDOException $e) {
			print "Error!" . $e->getMessage() . "<br/>";
			die();
		}
	}

	function create_cust($firs, $las, $email, $addrs, $username, $passwd) {
		try {
			$dbh = connectDB();
			$hashed = hash('sha256', $passwd);
			$statement = $dbh->prepare("SELECT COALESCE(MAX(customer_id), 1) + 1 FROM Customer");
			$statement->execute();
			$id = $statement->fetchColumn();

			$statement = $dbh->prepare("INSERT INTO Customer VALUES(:id, :email, :username, :passwd, :addrs, :las, :firs)");
			$statement->bindParam(":id", $id);
			$statement->bindParam(":email", $email);
			$statement->bindParam(":username", $username);
			$statement->bindParam(":passwd", $hashed);
			$statement->bindParam(":addrs", $addrs);
			$statement->bindParam(":las", $las);
			$statement->bindParam(":firs", $firs);
			$statement->execute();

		} catch (PDOException $e) {
			print "Error!" . $e->getMessage() . "<br/>";
			die();
		}
	}
?>