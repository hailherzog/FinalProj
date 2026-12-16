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
			if ($_SESSION["employee"]) {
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

	function get_flag($username) {
		try {
			$dbh = connectDB();
			$statement = $dbh->prepare("SELECT flag from Employee WHERE username = :username");
			$statement->bindParam(":username", $username);
			$statement->execute();
			$dbh = null;
			return $statement->fetchColumn();
		} catch (PDOException $e) {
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
		try{
			$dbh = connectDB();

			$statement = $dbh->prepare('SELECT product_id, quantity FROM In_cart WHERE customer_id = :customer_id');
			$statement->bindParam(':customer_id', $customer_id);
			$statement->execute();

			return $statement->fetchAll(PDO::FETCH_ASSOC);
		}catch (PDOException $e) {
			print "Error!" . $e->getMessage() . "<br/>";
			die();
		}
	}

	function add_to_cart($customer_id, $product_id) {
		try{
			$dbh = connectDB();

			$statement = $dbh->prepare('SELECT quantity FROM In_cart WHERE customer_id = :customer_id AND product_id = :product_id');
			$statement->bindParam(':customer_id', $customer_id);
			$statement->bindParam(':product_id', $product_id);
			$statement->execute();

			if ($statement->fetch(PDO::FETCH_ASSOC) == false) {
				$insert = $dbh->prepare('INSERT INTO In_cart (customer_id, product_id, quantity) VALUES (:customer_id, :product_id, 1)');

				$insert->bindParam(':customer_id', $customer_id);
				$insert->bindParam(':product_id', $product_id);
				$insert->execute();

			} else {

				$update = $dbh->prepare('UPDATE In_cart SET quantity = quantity + 1 WHERE customer_id = :customer_id AND product_id = :product_id');
				$update->bindParam(':customer_id', $customer_id);
				$update->bindParam(':product_id', $product_id);
				$update->execute();
			}

			$dbh = null;
		} catch (PDOException $e) {
			print "Error!" . $e->getMessage() . "<br/>";
			die();
		}
	}

	function remove_from_cart($customer_id, $product_id) {
		try {
			$dbh = connectDB();

			// 1. Check current quantity in the cart
			$statement = $dbh->prepare("SELECT quantity FROM In_cart WHERE customer_id = :customer_id AND product_id = :product_id");
			$statement->bindParam(':customer_id', $customer_id);
			$statement->bindParam(':product_id', $product_id);
			$statement->execute();

			$row = $statement->fetch(PDO::FETCH_ASSOC);

			// Stop if the item is not in the cart at all
			if (!$row) {
				$dbh = null;
				return;
			}

			if ((int)$row['quantity'] <= 1) {
				$delete = $dbh->prepare("DELETE FROM In_cart WHERE customer_id = :customer_id AND product_id = :product_id");
				$delete->bindParam(':customer_id', $customer_id);
				$delete->bindParam(':product_id', $product_id);
				$delete->execute();
			} else {
				$update = $dbh->prepare("UPDATE In_cart SET quantity = quantity - 1 WHERE customer_id = :customer_id AND product_id = :product_id");
				$update->bindParam(':customer_id', $customer_id);
				$update->bindParam(':product_id', $product_id);
				$update->execute();
			}

			$dbh = null;
		} catch (PDOException $e) {
			print "Error!" . $e->getMessage() . "<br/>";
			die();
		}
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

	function set_password($username, $password) {
		if($_SESSION["employee"]) {
			try {
				$dbh = connectDB();
				$hashed = hash('sha256', $password);
				$statement = $dbh->prepare("UPDATE Employee set password = :password WHERE username = :username");
				$statement->bindParam(':password', $hashed);
				$statement->bindParam(':username', $username);
				$statement->execute();
				$statement = $dbh->prepare("UPDATE Employee set flag = 0 WHERE username = :username");
				$statement->bindParam(':username', $username);
				$statement->execute();
				return 
				$dbh = null;
			} catch (PDOException $e) {
				print "Error! " . $e->getMessage() . "<br/>";
				die();
			}
		} else {
			try {
				$dbh = connectDB();
				$hashed = hash('sha256', $passwd);
				$statement = $dbh->prepare("UPDATE Customer set password = :password WHERE username = :username");
				$statement->bindParam(':password', $hashed);
				$statement->bindParam(':username', $username);
				$statement->execute();
				return $statement->fetch(PDO::FETCH_ASSOC); 
				$dbh = null;
			} catch (PDOException $e) {
				print "Error! " . $e->getMessage() . "<br/>";
				die();
			}
		}
	}

	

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

	function order($customer_id) {
		try {
			$dbh = connectDB();
			$statement = $dbh->prepare("CALL checkout(:customer_id, @order_id, @p_out_of_stock_product)");
			$statement->bindParam(":customer_if", $customer_id);
			$statement->execute();
			$statement->closecurser();

			$result = dbh->query("SELECT @order_id AS order_id, @out_of_stock AS out_of_stock") -> fetch(PDO::FETCH_ASSOC);
			return;

		} catch (PDOException $e) {
			print "Error!" . $e->getMessage() . "<br/>";
			die();
		}
	}
	function get_product_history($history_id)
	{
		try {
			$dbh = connectDB();

			$statement = $dbh->prepare("
				SELECT
					history_id,
					action_preformed,
					time_done,
					old_price,
					new_price,
					old_stock,
					new_stock
				FROM Product_history
				WHERE history_id = :history_id
			");

			$statement->bindParam(':history_id', $history_id, PDO::PARAM_INT);
			$statement->execute();

			return $statement->fetch(PDO::FETCH_ASSOC);
		}
		catch (PDOException $e)
		{
			die("Error: " . $e->getMessage());
		}
	}
	
	function get_hist_ids($product_id)
	{
		try {
			$dbh = connectDB();

			$statement = $dbh->prepare("
				SELECT history_id
				FROM Change_data
				WHERE product_id = :product_id
			");

			$statement->bindParam(':product_id', $product_id, PDO::PARAM_INT);
			$statement->execute();

			return $statement->fetchAll(PDO::FETCH_COLUMN);
		}
		catch (PDOException $e)
		{
			die("Error: " . $e->getMessage());
		}
	}

	
?>