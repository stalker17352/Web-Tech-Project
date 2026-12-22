<?php
class mydb
{
    function openConn()
    {
        return new mysqli("localhost", "root", "", "wtb");
    }

    // $data = array of "column name" => value
    function insertSeller($conn, $data)
    {
        $cols = implode(",", array_keys($data));
        $marks = implode(",", array_fill(0, count($data), "?"));
        $stmt = $conn->prepare("INSERT INTO seller ($cols) VALUES ($marks)");
        $values = array_values($data);
        $stmt->bind_param(str_repeat("s", count($values)), ...$values);
        return $stmt->execute();
    }

    function updateSellerByID($conn, $data, $id)
    {
        $set = implode("=?, ", array_keys($data)) . "=?";
        $stmt = $conn->prepare("UPDATE seller SET $set WHERE id=?");
        $values = array_values($data);
        $values[] = $id;
        $stmt->bind_param(str_repeat("s", count($data)) . "i", ...$values);
        return $stmt->execute();
    }

    function getSellerByEmail($conn, $email)
    {
        $stmt = $conn->prepare("SELECT * FROM seller WHERE email=?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        return $stmt->get_result();
    }

    function getSellerByUserID($conn, $userid)
    {
        $stmt = $conn->prepare("SELECT * FROM seller WHERE userid=?");
        $stmt->bind_param("s", $userid);
        $stmt->execute();
        return $stmt->get_result();
    }

    function checkLogin($conn, $email, $password)
    {
        $row = $this->getSellerByEmail($conn, $email)->fetch_assoc();
        return $row && password_verify($password, $row["password"]);
    }

    function searchSeller($conn, $key)
    {
        $stmt = $conn->prepare("SELECT userid,owner_name,shop_name,shop_type,email,phone
                                FROM seller WHERE owner_name=? OR shop_name=?");
        $stmt->bind_param("ss", $key, $key);
        $stmt->execute();
        return $stmt->get_result();
    }

    // ---- product table ----
    function insertProduct($conn, $sid, $name, $cat, $price, $qty)
    {
        $stmt = $conn->prepare("INSERT INTO product (seller_id,name,category,price,quantity) VALUES (?,?,?,?,?)");
        $stmt->bind_param("issdi", $sid, $name, $cat, $price, $qty);
        return $stmt->execute();
    }

    // empty $key = all products of this seller
    function getProducts($conn, $sid, $key = "")
    {
        $like = "%" . $key . "%";
        $stmt = $conn->prepare("SELECT * FROM product WHERE seller_id=? AND (name LIKE ? OR category LIKE ?) ORDER BY name");
        $stmt->bind_param("iss", $sid, $like, $like);
        $stmt->execute();
        return $stmt->get_result();
    }

    function getProductByID($conn, $id, $sid)
    {
        $stmt = $conn->prepare("SELECT * FROM product WHERE id=? AND seller_id=?");
        $stmt->bind_param("ii", $id, $sid);
        $stmt->execute();
        return $stmt->get_result();
    }

    function updateProduct($conn, $id, $sid, $name, $cat, $price, $qty)
    {
        $stmt = $conn->prepare("UPDATE product SET name=?,category=?,price=?,quantity=? WHERE id=? AND seller_id=?");
        $stmt->bind_param("ssdiii", $name, $cat, $price, $qty, $id, $sid);
        return $stmt->execute();
    }

    function deleteProduct($conn, $id, $sid)
    {
        $stmt = $conn->prepare("DELETE FROM product WHERE id=? AND seller_id=?");
        $stmt->bind_param("ii", $id, $sid);
        return $stmt->execute();
    }

    function closeConn($conn)
    {
        $conn->close();
    }
}
?>
