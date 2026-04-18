window.onload = function() {
    fetch('../php/loaned_books.php')
    .then(response => {
        if (!response.ok) {
            throw new Error('Network response was not ok');
        }
        return response.json(); // Automatically parse the JSON
    })
    .then(books => {
        const booksGrid = document.getElementById('books-grid');
        booksGrid.innerHTML = ''; // Clear the grid before appending new books

        if (books.length === 0) {
            booksGrid.innerHTML = '<p>No loaned books found.</p>';
            return;
        }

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

            const loanedTo = document.createElement('p');
            loanedTo.innerText = `Loaned to: ${book.loanedTo}`;

            const loanedOn = document.createElement('p');
            loanedOn.innerText = `Loaned on: ${book.loanedOn}`;

            const returnDate = document.createElement('p');
            returnDate.innerText = `Return by: ${book.returnDate}`;

            const course = document.createElement('a');
            course.innerText = `Download Book PDF`;
            course.href = `download_pdf.php?book_name=${book.bookName}`;
            course.classList.add('download-link');

            bookInfo.appendChild(bookTitle);
            bookInfo.appendChild(bookCode);
            bookInfo.appendChild(loanedTo);
            bookInfo.appendChild(loanedOn);
            bookInfo.appendChild(returnDate);
            bookInfo.appendChild(course);

            bookCard.appendChild(bookCover);
            bookCard.appendChild(bookInfo);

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
    document.body.classList.remove('loading');
});
