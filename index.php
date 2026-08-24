<?php
    include("./pdo_connect.php");
    $users = Execute($DBH, "SELECT * FROM students");
?>
<header>
    <link rel="stylesheet" href="index.css">
</header>
<?php
    if ($users->rowCount() == 0){
        echo "<div class='empty-state'>Empty</div>";
    }
    else 
        {
            $table = '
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
                    <tbody> ';
                while($user = $users->fetch()){
                    $id = $user["id"];
                    $name = $user["name"];
                    $age = $user["age"];
                    $group_id = $user["group_id"];
                    $group_name = ExecuteWithParams($DBH, "SELECT * FROM `groups` WHERE id = ?", array($group_id))->fetch()["name"];
                    $table .= <<<TEXT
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
                            <td>
                                <button data-id=$id>
                                    DELETE
                                </button>
                            </td>
                        </tr>
                    TEXT;
                }
                $table .= '</tbody>
                    </table>';
            echo $table;
        }
?>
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
        if (responce.ok)
            document.location = `/index.php`;
        alert(await responce.text());
    });
    document.querySelectorAll('button').forEach((e)=>e.addEventListener('click', async (e)=>{
        const btn = e.target;
        const user_id = btn.dataset.id;
        const url = `/delete_user.php/${user_id}`;
        const responce = await fetch(url, {
            method: "DELETE"
        });
        if (responce.ok)
            document.location = `/index.php`;
        alert(await responce.text());
    }));
</script>