const books = [
{
    id: 1,
    title: "The Alchemist",
    author: "Paulo Coelho",
    category: "Fiction",
    format: "Paperback",
    price: 18.99,
    rating: "★★★★★",
    image: "https://cdn.shopify.com/s/files/1/0674/5433/7265/files/9780062315007_p0.jpg?v=1765241683&width=422&height=639&crop=center"
},

{
    id: 2,
    title: "Atomic Habits",
    author: "James Clear",
    category: "Self Help",
    format: "Hardcover",
    price: 22.50,
    rating: "★★★★★",
    image: "https://cdn.shopify.com/s/files/1/0674/5433/7265/files/9780735211292_p0.jpg?v=1765181695&width=422&height=637&crop=center"
},

{
    id: 3,
    title: "Harry Potter",
    author: "J. K. Rowling",
    category: "Fantasy",
    format: "Paperback",
    price: 24.99,
    rating: "★★★★★",
    image: "https://cdn.shopify.com/s/files/1/0674/5433/7265/files/9781546154419_p0.jpg?v=1768970101&width=422&height=612&crop=center"
},

{
    id: 4,
    title: "The Great Gatsby",
    author: "F. Scott Fitzgerald",
    category: "Classic",
    format: "Hardcover",
    price: 19.99,
    rating: "★★★★☆",
    image: "https://cdn.shopify.com/s/files/1/0674/5433/7265/files/9781454961819_p0.jpg?v=1768964561&width=422&height=633&crop=center"
},

{
    id: 5,
    title: "Pride & Prejudice",
    author: "Jane Austen",
    category: "Classic",
    format: "Paperback",
    price: 15.99,
    rating: "★★★★★",
    image: "https://cdn.shopify.com/s/files/1/0674/5433/7265/files/9781454947547_p0.jpg?v=1768962282&width=500&height=765&crop=center"
},

{
    id: 6,
    title: "The Book Thief",
    author: "Markus Zusak",
    category: "Historical Fiction",
    format: "Hardcover",
    price: 20.99,
    rating: "★★★★★",
    image: "https://cdn.shopify.com/s/files/1/0674/5433/7265/files/9780375842207_p0.jpg?v=1771646042&width=422&height=652&crop=center"
},

{
    id: 7,
    title: "Think and Grow Rich",
    author: "Napoleon Hill",
    category: "Self Help",
    format: "Paperback",
    price: 16.99,
    rating: "★★★★☆",
    image: "https://cdn.shopify.com/s/files/1/0674/5433/7265/files/9781585424337_p0.jpg?v=1765762782&width=422&height=602&crop=center"
},

{
    id: 8,
    title: "Ikigai",
    author: "Héctor García",
    category: "Self Help",
    format: "Paperback",
    price: 17.99,
    rating: "★★★★★",
    image: "https://cdn.shopify.com/s/files/1/0674/5433/7265/files/9780143130727_p0.jpg?v=1765267332&width=422&height=597&crop=center"
},
{
    id: 9,
    title: "Night Watch",
    author: "Paulo Coelho",
    category: "Fiction",
    format: "Paperback",
    price: 18.99,
    rating: "★★★★★",
    image: "https://cdn.shopify.com/s/files/1/0674/5433/7265/files/9781954118812_p0.jpg?v=1779235212&width=250&height=377&crop=center"
},

{
    id: 10,
    title: "Atomic Habits",
    author: "James Clear",
    category: "Self Help",
    format: "Hardcover",
    price: 22.50,
    rating: "★★★★★",
    image: "https://cdn.shopify.com/s/files/1/0674/5433/7265/files/9781668236512_p0.jpg?v=1776257763&width=250&height=380&crop=center"
},

{
    id: 11,
    title: "Harry Potter",
    author: "J. K. Rowling",
    category: "Fantasy",
    format: "Paperback",
    price: 24.99,
    rating: "★★★★★",
    image: "https://cdn.shopify.com/s/files/1/0674/5433/7265/files/9780593804216_p0.jpg?v=1775530100&width=250&height=370&crop=center"
},

{
    id: 12,
    title: "The Great Gatsby",
    author: "F. Scott Fitzgerald",
    category: "Classic",
    format: "Hardcover",
    price: 19.99,
    rating: "★★★★☆",
    image: "https://cdn.shopify.com/s/files/1/0674/5433/7265/files/9781682818084_p0.jpg?v=1784130778&width=250&height=375&crop=center"
},

{
    id: 13,
    title: "Pride & Prejudice",
    author: "Jane Austen",
    category: "Classic",
    format: "Paperback",
    price: 15.99,
    rating: "★★★★★",
    image: "https://cdn.shopify.com/s/files/1/0674/5433/7265/files/9781454947547_p0.jpg?v=1768962282&width=500&height=765&crop=center"
},

{
    id: 14,
    title: "The Book Thief",
    author: "Markus Zusak",
    category: "Historical Fiction",
    format: "Hardcover",
    price: 20.99,
    rating: "★★★★★",
    image: "https://cdn.shopify.com/s/files/1/0674/5433/7265/files/9781324096733_p0.jpg?v=1778261100&width=250&height=375&crop=center"
},

{
    id: 15,
    title: "Think and Grow Rich",
    author: "Napoleon Hill",
    category: "Self Help",
    format: "Paperback",
    price: 16.99,
    rating: "★★★★☆",
    image: "https://cdn.shopify.com/s/files/1/0674/5433/7265/files/9781668216361_p0.jpg?v=1776047813&width=250&height=386&crop=center"
},

{
    id: 16,
    title: "Ikigai",
    author: "Héctor García",
    category: "Self Help",
    format: "Paperback",
    price: 17.99,
    rating: "★★★★★",
    image: "https://cdn.shopify.com/s/files/1/0674/5433/7265/files/9780063511637_p0.jpg?v=1774471825&width=250&height=380&crop=center"
},
{
    id: 17,
    title: "Atomic Habits",
    author: "James Clear",
    category: "Self Help",
    format: "Hardcover",
    price: 22.99,
    rating: "★★★★★",
    image: "https://cdn.shopify.com/s/files/1/0674/5433/7265/files/9781982112837_p0.jpg?v=1784017308&width=250&height=389&crop=center"
},

{
    id: 18,
    title: "Rich Dad Poor Dad",
    author: "Robert Kiyosaki",
    category: "Finance",
    format: "Paperback",
    price: 18.99,
    rating: "★★★★★",
    image: "https://cdn.shopify.com/s/files/1/0674/5433/7265/files/9781668075098_p0.jpg?v=1784044780&width=250&height=381&crop=center"
},

{
    id: 19,
    title: "The Psychology of Money",
    author: "Morgan Housel",
    category: "Finance",
    format: "Paperback",
    price: 19.99,
    rating: "★★★★★",
    image: "https://cdn.shopify.com/s/files/1/0674/5433/7265/files/9781250382597_p0.jpg?v=1765210588&width=250&height=360&crop=center"
},

{
    id: 20,
    title: "Ikigai",
    author: "Héctor García",
    category: "Self Help",
    format: "Paperback",
    price: 17.99,
    rating: "★★★★★",
    image: "https://cdn.shopify.com/s/files/1/0674/5433/7265/files/9780593230862_p0.jpg?v=1771478723&width=250&height=375&crop=center"
},

{
    id: 21,
    title: "Think and Grow Rich",
    author: "Napoleon Hill",
    category: "Self Help",
    format: "Paperback",
    price: 16.99,
    rating: "★★★★☆",
    image: "https://cdn.shopify.com/s/files/1/0674/5433/7265/files/9781668216361_p0.jpg?v=1776047813&width=250&height=386&crop=center"
},

{
    id: 22,
    title: "The Mountain Is You",
    author: "Brianna Wiest",
    category: "Self Help",
    format: "Paperback",
    price: 20.99,
    rating: "★★★★★",
    image: "https://cdn.shopify.com/s/files/1/0674/5433/7265/files/9798897101481_p0.jpg?v=1765278842&width=250&height=380&crop=center"
},

{
    id: 23,
    title: "The 5 AM Club",
    author: "Robin Sharma",
    category: "Self Help",
    format: "Hardcover",
    price: 21.99,
    rating: "★★★★☆",
    image: "https://cdn.shopify.com/s/files/1/0674/5433/7265/files/9781324006848_p0.jpg?v=1765225478&width=250&height=363&crop=center"
},

{
    id: 24,
    title: "The Power of Now",
    author: "Eckhart Tolle",
    category: "Spiritual",
    format: "Paperback",
    price: 18.99,
    rating: "★★★★★",
    image: "https://cdn.shopify.com/s/files/1/0674/5433/7265/files/9781577314806_p0.jpg?v=1779995837&width=422&height=653&crop=center"
},
{
    id: 25,
    title: "Harry Potter",
    author: "J. K. Rowling",
    category: "Children",
    format: "Hardcover",
    price: 24.99,
    rating: "★★★★★",
    image: "https://cdn.shopify.com/s/files/1/0674/5433/7265/files/9781546154419_p0.jpg?v=1768970101&width=422&height=612&crop=center"
},

{
    id: 26,
    title: "Matilda",
    author: "Roald Dahl",
    category: "Children",
    format: "Paperback",
    price: 16.99,
    rating: "★★★★★",
    image: "https://cdn.shopify.com/s/files/1/0674/5433/7265/files/9780142410370_p0.jpg?v=1765267408&width=422&height=646&crop=center"
},

{
    id: 27,
    title: "Charlie and the Chocolate Factory",
    author: "Roald Dahl",
    category: "Children",
    format: "Paperback",
    price: 17.99,
    rating: "★★★★★",
    image: "https://cdn.shopify.com/s/files/1/0674/5433/7265/files/9780142410318_p0.jpg?v=1768990590&width=422&height=646&crop=center"
},

{
    id: 28,
    title: "Diary of a Wimpy Kid",
    author: "Jeff Kinney",
    category: "Children",
    format: "Paperback",
    price: 15.99,
    rating: "★★★★☆",
    image: "https://cdn.shopify.com/s/files/1/0674/5433/7265/files/9781419782695_p0.jpg?v=1768994073&width=422&height=622&crop=center"
},

{
    id: 29,
    title: "The Gruffalo",
    author: "Julia Donaldson",
    category: "Children",
    format: "Paperback",
    price: 13.99,
    rating: "★★★★★",
    image: "https://cdn.shopify.com/s/files/1/0674/5433/7265/files/9780803730472_p0.jpg?v=1765269203&width=422&height=528&crop=center"
},

{
    id: 30,
    title: "Charlotte's Web",
    author: "E. B. White",
    category: "Children",
    format: "Paperback",
    price: 14.99,
    rating: "★★★★★",
    image: "https://cdn.shopify.com/s/files/1/0674/5433/7265/files/9780064400558_p0.jpg?v=1768989587&width=422&height=622&crop=center"
},

{
    id: 31,
    title: "The Cat in the Hat",
    author: "Dr. Seuss",
    category: "Children",
    format: "Paperback",
    price: 12.99,
    rating: "★★★★☆",
    image: "https://cdn.shopify.com/s/files/1/0674/5433/7265/files/9781250363077_p0.jpg?v=1772659177&width=422&height=652&crop=center"
},

{
    id: 32,
    title: "The Very Hungry Caterpillar",
    author: "Eric Carle",
    category: "Children",
    format: "Paperback",
    price: 11.99,
    rating: "★★★★★",
    image: "https://cdn.shopify.com/s/files/1/0674/5433/7265/files/9798217141746_p0.jpg?v=1768971379&width=422&height=420&crop=center"
},
{
    id: 33,
    title: "Wings of Fire",
    author: "A. P. J. Abdul Kalam",
    category: "Biography",
    format: "Paperback",
    price: 16.99,
    rating: "★★★★★",
    image: "https://cdn.shopify.com/s/files/1/0674/5433/7265/files/9798225008284_p0.jpg?v=1765274081&width=422&height=422&crop=center"
},

{
    id: 34,
    title: "Steve Jobs",
    author: "Walter Isaacson",
    category: "Biography",
    format: "Hardcover",
    price: 24.99,
    rating: "★★★★★",
    image: "https://cdn.shopify.com/s/files/1/0674/5433/7265/files/9781982176860_p0.jpg?v=1782521826&width=422&height=638&crop=center"
},

{
    id: 35,
    title: "Becoming",
    author: "Michelle Obama",
    category: "Biography",
    format: "Hardcover",
    price: 22.99,
    rating: "★★★★★",
    image: "https://cdn.shopify.com/s/files/1/0674/5433/7265/files/9781524763145_p0.jpg?v=1765233581&width=422&height=640&crop=center"
},

{
    id: 36,
    title: "Elon Musk",
    author: "Walter Isaacson",
    category: "Biography",
    format: "Hardcover",
    price: 25.99,
    rating: "★★★★★",
    image: "https://cdn.shopify.com/s/files/1/0674/5433/7265/files/9781982181284_p0.jpg?v=1768979691&width=422&height=645&crop=center"
},

{
    id: 37,
    title: "Shoe Dog",
    author: "Phil Knight",
    category: "Biography",
    format: "Paperback",
    price: 19.99,
    rating: "★★★★★",
    image: "https://cdn.shopify.com/s/files/1/0674/5433/7265/files/9781501135927_p0.jpg?v=1765112783&width=422&height=633&crop=center"
},

{
    id: 38,
    title: "Long Walk to Freedom",
    author: "Nelson Mandela",
    category: "Biography",
    format: "Paperback",
    price: 18.99,
    rating: "★★★★★",
    image: "https://cdn.shopify.com/s/files/1/0674/5433/7265/files/9780316548182_p0.jpg?v=1772212520&width=422&height=643&crop=center"
},

{
    id: 39,
    title: "The Diary of a Young Girl",
    author: "Anne Frank",
    category: "Biography",
    format: "Paperback",
    price: 17.99,
    rating: "★★★★★",
    image: "https://cdn.shopify.com/s/files/1/0674/5433/7265/files/9780385480338_p0.jpg?v=1764980099&width=422&height=652&crop=center"
},

{
    id: 40,
    title: "Einstein",
    author: "Walter Isaacson",
    category: "Biography",
    format: "Hardcover",
    price: 23.99,
    rating: "★★★★☆",
    image: "https://cdn.shopify.com/s/files/1/0674/5433/7265/files/9780743264747_p0.jpg?v=1768984324&width=422&height=636&crop=center"
}
]