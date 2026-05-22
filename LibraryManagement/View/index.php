<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <title>Library Management</title>
        <link rel="stylesheet" href="style.css">
    </head>
    <body>
        <h1>Library Management</h1>
        <table>
            <caption>Books List</caption>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Title</th>
                    <th>Author</th>
                    <th>Category</th>
                    <th>Availability Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody id="bookList">
            </tbody>
        </table>

        <form id="addForm">
            <fieldset>
                <legend>Add Books</legend>
                <input type="text" id="add_title" required maxlength="200" placeholder="Book Title"><br><br>
                <input type="text" id="add_author" required maxlength="200" placeholder="Author's name"><br><br>
                <input type="text" id="add_category" required maxlength="200" placeholder="Book Category"><br><br>
                <button type="submit" id="addBtn">ADD</button>
            </fieldset>
        </form>

        <form id="updateForm">
            <input type="hidden" id="update_id">
            <fieldset>
                <legend>Update Books</legend>
                <input type="text" id="update_title" required maxlength="200" placeholder="Book Title"><br><br>
                <input type="text" id="update_author" required maxlength="200" placeholder="Author's name"><br><br>
                <input type="text" id="update_category" required maxlength="200" placeholder="Book Category"><br><br>
                <select id="update_available">
                    <option value="yes">available</option>
                    <option value="no">borrowed</option>
                </select><br><br>
                <button type="submit" id="updateBtn">UPDATE</button>
            </fieldset>
        </form>

        <script>
            window.onload = function() {
                fetchBooks();
                document.getElementById("addForm").addEventListener("submit", function(event) {
                    event.preventDefault();
                    const data = {
                        title: document.getElementById("add_title").value,
                        author: document.getElementById("add_author").value,
                        category: document.getElementById("add_category").value
                    };

                    fetch("../Controller/controlBooks.php?action=add", {
                        method: "POST",
                        headers: {"Content-Type": "application/json"},
                        body: JSON.stringify(data)
                    })
                    .then(res => res.json())
                    .then(res => {
                        alert(res.message);
                        if(res.status === "success"){
                            document.getElementById("addForm").reset();
                            fetchBooks();
                        }
                    });
                });

                document.getElementById("updateForm").addEventListener("submit", function(event) {
                    event.preventDefault();
                    const id = document.getElementById("update_id").value;
                    if(!id) { alert("Please click edit on a book first."); return; }

                    const data = {
                        id: id,
                        title: document.getElementById("update_title").value,
                        author: document.getElementById("update_author").value,
                        category: document.getElementById("update_category").value,
                        available: document.getElementById("update_available").value
                    };

                    fetch("../Controller/controlBooks.php?action=update", {
                        method: "POST",
                        headers: {"Content-Type": "application/json"},
                        body: JSON.stringify(data)
                    })
                    .then(res => res.json())
                    .then(res => {
                        alert(res.message);
                        if(res.status === "success"){
                            document.getElementById("updateForm").reset();
                            document.getElementById("update_id").value = "";
                            fetchBooks();
                        }
                    });
                });
            };

            function fetchBooks(){
                fetch("../Controller/controlBooks.php?action=fetch")
                .then(res => res.json())
                .then(res => {
                    if(res.status === "success"){
                        const bookList = document.getElementById("bookList");
                        bookList.innerHTML = "";
                        
                        res.data.forEach(book => {
                            const tr = document.createElement("tr");

                            const tdId = document.createElement("td");
                            tdId.innerText = book.id;

                            const tdTitle = document.createElement("td");
                            tdTitle.innerText = book.bookTitle;

                            const tdAuthor = document.createElement("td");
                            tdAuthor.innerText = book.author;

                            const tdCategory = document.createElement("td");
                            tdCategory.innerText = book.category;

                            const tdStatus = document.createElement("td");
                            tdStatus.innerText = book.available === 'yes' ? 'Available' : 'Borrowed';

                            const tdActions = document.createElement("td");
                            
                            const editBtn = document.createElement("button");
                            editBtn.innerText = "Edit";
                            editBtn.onclick = () => populateUpdateForm(book.id, book.bookTitle, book.author, book.category, book.available);
                            
                            const deleteBtn = document.createElement("button");
                            deleteBtn.innerText = "Delete";
                            deleteBtn.onclick = () => deleteBook(book.id);

                            tdActions.appendChild(editBtn);
                            tdActions.appendChild(deleteBtn);

                            tr.appendChild(tdId);
                            tr.appendChild(tdTitle);
                            tr.appendChild(tdAuthor);
                            tr.appendChild(tdCategory);
                            tr.appendChild(tdStatus);
                            tr.appendChild(tdActions);

                            bookList.appendChild(tr);
                        });
                    } else {
                        alert(res.message);
                    }
                });
            }
            function populateUpdateForm(id, title, author, category, available){
                document.getElementById("update_id").value = id;
                document.getElementById("update_title").value = title;
                document.getElementById("update_author").value = author;
                document.getElementById("update_category").value = category;
                document.getElementById("update_available").value = available;
            }
            function deleteBook(id){
                if(confirm("Are you sure you want to delete this book?")){
                    fetch("../Controller/controlBooks.php?action=delete", {
                        method: "POST",
                        headers: {"Content-Type": "application/json"},
                        body: JSON.stringify({id: id})
                    })
                    .then(res => res.json())
                    .then(res => {
                        alert(res.message);
                        if(res.status === "success"){
                            fetchBooks();
                        }
                    });
                }
            }
        </script>
    </body>
</html>
