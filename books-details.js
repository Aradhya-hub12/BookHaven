const params = new URLSearchParams(window.location.search);

const bookId = params.get("id");

console.log(bookId);
const selectedBook = books.find(function(book){

    return book.id == bookId;

});

console.log(selectedBook);
console.log(selectedBook.image);

document.getElementById("bookImage").src = selectedBook.image;

document.getElementById("bookTitle").textContent = selectedBook.title;
document.getElementById("bookAuthor").textContent = selectedBook.author;
document.getElementById("bookCategory").textContent = selectedBook.category;
document.getElementById("bookPrice").textContent = "$" + selectedBook.price;