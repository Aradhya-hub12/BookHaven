const searchinput = document.getElementById("searchinput");
const suggestions = document.getElementById("suggestions");
console.log(searchinput);
console.log(books);
searchInput.addEventListener("input", function () {
 
    const searchText = searchInput.value;
    const filteredBooks = books.filter(function (book) {
         
        return book.title.toLowerCase().includes(searchText.toLowerCase());

    });

   suggestions.innerHTML = "";

filteredBooks.forEach(function(book){

    suggestions.innerHTML += `
        <p>${book.title}</p>
    `;

});
});
