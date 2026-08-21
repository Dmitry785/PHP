<?php
    include("./mysqli_connect.php");
?>
<table>
    <thead>
        <th>
            Id
        </th>
        <th>
            Name
        </th>
        <th>
            Age
        </th>
        <th>
            Group
        </th>
    </thead>
    <tbody>
        <?php
            $users = Execute($mysqli, "SELECT * FROM students");
            while($user = $users->fetch_assoc()){
                $id = $user["id"];
                $name = $user["name"];
                $age = $user["age"];
                $group_id = $user["group_id"];
                $group_name = Execute($mysqli, "SELECT * FROM `groups` WHERE id = $group_id")->fetch_assoc()["name"];
                echo <<<TEXT
                    <tr>
                        <td>
                            $id
                        </td>
                        <td>
                            $name
                        </td>
                        <td>
                            $age
                        </td>
                        <td>
                            $group_name
                        </td>
                    </tr>
                TEXT;

            }
        ?>
    </tbody>
</table>

<form>
    <input placeholder="Name" name="name" require> <br>
    <input placeholder="Age" type="number" name="age" require> <br>
    <input placeholder="Group" name="group" require> <br>
    <input type="submit">
</form>

<script>
    document.querySelector('form').addEventListener('submit', async (e)=>{
        e.preventDefault();
        const formData = new FormData(e.target);
        const responce = await fetch("/add_user.php", {
            method: "POST",
            body: formData
        });
        document.location = `/index.php`;
    })
</script>