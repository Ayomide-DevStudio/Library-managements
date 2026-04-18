window.onload = function() {
    fetch('../php/user/avail.php')
    .then(response => {
        if (!response.ok) {
            throw new Error('Network response was not ok');
        }
        return response.json(); // Automatically parses the JSON response
    })
    .then(books => {
        console.log('Parsed response:', books); // Log the parsed JSON data

        if (!Array.isArray(books) || books.length === 0) {
            throw new Error('No books found or malformed JSON');
        }

        const booksGrid = document.getElementById('books-grid');
        booksGrid.innerHTML = ''; // Clear the grid before appending new books

        books.forEach(book => {
            const bookCard = document.createElement('div');
            bookCard.classList.add('book-card');

            const bookCover = document.createElement('div');
            bookCover.classList.add('book-cover');
            const img = document.createElement('img');
            img.src = book.cover ? book.cover : 'default-cover.jpg';
            img.alt = book.bookName;
            bookCover.appendChild(img);

            const bookInfo = document.createElement('div');
            bookInfo.classList.add('book-info');

            const bookTitle = document.createElement('h2');
            bookTitle.innerText = book.bookName;

            const bookCode = document.createElement('p');
            bookCode.innerText = `BookCode: ${book.bookCode}`;

            const author1 = document.createElement('p');
            author1.innerText = `Author 1: ${book.authorName}`;

            const author2 = document.createElement('p');
            author2.innerText = `Author 2: ${book.authorName2 || 'N/A'}`;

            const course = document.createElement('a');
            course.innerText = `Download Course PDF`;
            course.href = `../php/download_pdf.php?book_name=${book.bookName}`;
            course.classList.add('download-link');

            const tags = document.createElement('p');
            tags.innerText = `Tags: ${book.tags}`;

            // Append elements to book info
            bookInfo.appendChild(bookTitle);
            bookInfo.appendChild(bookCode);
            bookInfo.appendChild(author1);
            bookInfo.appendChild(author2);
            bookInfo.appendChild(course);
            bookInfo.appendChild(tags);

            // Append book cover and info to the book card
            bookCard.appendChild(bookCover);
            bookCard.appendChild(bookInfo);

            // Append the book card to the grid
            booksGrid.appendChild(bookCard);
        });
    })
    .catch(error => {
        console.error('Error fetching books:', error);
    });
};

// Allow all to load
window.addEventListener('load', function() {
    document.body.style.visibility = 'visible';
});

window.addEventListener('load', function() {
    // Once everything (including CSS) is loaded, remove the 'loading' class
    document.body.classList.remove('loading');
});
