document.addEventListener('DOMContentLoaded', function () {
    // Get search bars and result containers
    const studentSearchBar = document.getElementById('Students_search');
    const bookSearchBar = document.getElementById('Books_search');
    const searchResults = document.getElementById('modal-results'); // Use modal for displaying results

    // Modal Elements
    const modal = document.getElementById("search-modal");
    const closeModal = document.getElementsByClassName("close")[0];

    // Function to open modal and show search results
    function openModal() {
        modal.style.display = "flex"; // Display modal with flex layout
    }

    // Close modal when "X" is clicked
    closeModal.onclick = function() {
        modal.style.display = "none";
    }

    // Close modal when clicking outside of it
    window.onclick = function(event) {
        if (event.target == modal) {
            modal.style.display = "none";
        }
    }

    // Function to make AJAX call for student or book search
    function search(query, type) {
        const xhr = new XMLHttpRequest();
        xhr.open('GET', `../php/search.php?query=${query}&type=${type}`, true);
        xhr.onreadystatechange = function () {
            if (xhr.readyState === 4 && xhr.status === 200) {
                const data = JSON.parse(xhr.responseText);
                let output = '';

                if (type === 'students') {
                    output += '<h2>Students</h2><ul>';
                    data.students.forEach(student => {
                        output += `<li>${student.name} - ${student.email}</li>`;
                    });
                    output += '</ul>';
                } else if (type === 'books') {
                    output += '<h2>Books</h2><ul>';
                    data.books.forEach(book => {
                        output += `<li>${book.title} by ${book.author}</li>`;
                    });
                    output += '</ul>';
                }

                searchResults.innerHTML = output;
                openModal(); // Show the modal with the results
            }
        };
        xhr.send();
    }

  

    // Event listener for book search
    bookSearchBar.addEventListener('input', function () {
        const query = bookSearchBar.value;
        if (query.length > 0) {
            search(query, 'books');
        } else {
            searchResults.innerHTML = '';
        }
    });

   

    document.getElementById('show_books').addEventListener('click', function () {
        search('', 'books');  // Empty query to show all books
    });
});


document.addEventListener('DOMContentLoaded', function() {
    // Fetch data from the server
    fetch('../php/fetch_data.php')  // Ensure the correct file path
        .then(response => response.json())
        .then(data => {
          
            // Display Books in a table format
            let bookRows = '';
            data.books.forEach(book => {
                bookRows += `
                    <tr>
                        <td><img src="${book.coverUrl}" alt="Book cover" class="cover-img"></td>
                        <td>${book.title}</td>
                        <td>${book.author}</td>
                        <td>
                               <div class="button-container">
                                    <button class="main-btn">Options</button>
                                    <div class="hover-options">
                                        <button class="option-btn" id="viewBtn">View</button>
                                        <button class="option-btn" id="addBtn">Add</button>
                                    </div>
                                </div>
                        </td>
                    </tr>
                `;
            });
            document.getElementById('books').innerHTML = bookRows;
        })
        .catch(error => console.error('Error fetching data:', error));
});


//loader
// // Show loader
// function showLoader() {
//     document.getElementById('loader').style.display = 'block';
// }

// // Hide loader
// function hideLoader() {
//     document.getElementById('loader').style.display = 'none';
// }

// // Example: Using with AJAX request
// document.addEventListener("DOMContentLoaded", function() {
//     const xhr = new XMLHttpRequest();
    
//     // Show the loader when the request starts
//     xhr.onreadystatechange = function() {
//         if (xhr.readyState === XMLHttpRequest.OPENED) {
//             showLoader();
//         }
        
//         // Hide the loader when the request is complete
//         if (xhr.readyState === XMLHttpRequest.DONE) {
//             hideLoader();
//         }
//     };
    
//     // Simulate a request
//     xhr.open("GET", "your-api-endpoint", true);
//     xhr.send();
// });

// Popup logic
const popup = document.getElementById("popup");
const closeBtn = document.querySelector(".close-btn");

document.getElementById("viewBtn").addEventListener("click", function() {
    // Assuming you want to get details of a specific book (book ID can be dynamic)
    const bookId = 1; // This could be dynamically set or passed to this function
    fetchBookDetails(bookId);
});

document.getElementById("addBtn").addEventListener("click", function() {
    // Redirect to add.php
    window.location.href = "add.php";
});

closeBtn.onclick = function() {
    popup.style.display = "none";
}

// Fetch book details with AJAX
function fetchBookDetails(bookId) {
    const xhr = new XMLHttpRequest();
    xhr.open("POST", "fetchBookDetails.php", true);
    xhr.setRequestHeader("Content-Type", "application/x-www-form-urlencoded");

    xhr.onload = function() {
        if (xhr.status === 200) {
            const response = JSON.parse(xhr.responseText);
            // Display the book details in the popup
            document.getElementById("book-details").innerHTML = `
                <p>Title: ${response.title}</p>
                <p>Author: ${response.author}</p>
                <p>Description: ${response.description}</p>
            `;
            popup.style.display = "block"; // Show the popup
        }
    };

    xhr.send("bookId=" + bookId); // Sending the bookId to the server
}