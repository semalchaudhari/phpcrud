<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>

<body>
    <script>
        fetch('getuser.php')
            .then(response => response.json())
            .then(({
                users
            }) => {

                users.forEach(user => {
                    document.body.innerHTML += `
                        <div>
                            <h2>${user.name}</h2>
                            <p>Email: ${user.email}</p>
                            <p>Mobile: ${user.mobile}</p>
                        </div>
                    `;
                });

            })
            .catch(error => {
                console.error('Error fetching user page:', error);
            });
    </script>
</body>

</html>