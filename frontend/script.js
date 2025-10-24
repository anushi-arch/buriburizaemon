// Sample news data
const newsData = [
    {
        headline: "Cargo Launch on 31st SpaceX Resupply Mission to Station",
        details: "A leading tech company has acquired a startup specializing in AI technologies. The deal is expected to shape the future of AI development."
    },
    {
        headline: "NASA Sets Coverage for its SpaceX Crew-9 Dragon Station Relocation",
        details: "In preparation for the arrival of NASA’s SpaceX 31st commercial resupply services mission, four crew members aboard the International Space Station will relocate the agency’s SpaceX Crew-9 Dragon spacecraft to a different docking port Sunday, Nov. 3."
    },
    {
        headline: "New Green Energy Bill Passed in Congress",
        details: "A landmark bill aimed at reducing carbon emissions and boosting renewable energy production has passed in Congress."
    },
    {
        headline: "Exploring Mars: Latest Space Mission Success",
        details: "NASA's recent Mars rover mission has successfully landed, and scientists are now analyzing samples to learn more about the planet's past."
    }
];

let currentNewsIndex = 0;

// Function to show the news popup with specific news
function showNewsPopup(news) {
    const popup = document.getElementById('newsPopup');
    const headline = document.getElementById('headline');
    const details = document.getElementById('details');
    
    headline.textContent = news.headline;
    details.textContent = news.details;

    // Show the popup
    popup.style.display = 'block';

    // Automatically close the popup after 5 seconds
    setTimeout(hideNewsPopup, 5000);
}

// Function to hide the news popup
function hideNewsPopup() {
    const popup = document.getElementById('newsPopup');
    popup.style.display = 'none';
}

// Function to cycle through news
function cycleNews() {
showNewsPopup(newsData[currentNewsIndex]);
    currentNewsIndex = (currentNewsIndex + 1) % newsData.length; // Move to the next news, loop back to the start
}

// Trigger news pop-ups every 10 seconds
setInterval(cycleNews, 10000); // Update the interval as needed (e.g., 10 seconds)

// Close button functionality
document.getElementById('closeBtn').addEventListener('click', hideNewsPopup);
// JavaScript function to toggle the visibility of the image gallery
function showImages() {
    var gallery = document.getElementById("image-gallery");
    gallery.style.display = gallery.style.display ==="none" ? "flex" : "none";
}
// JavaScript function to toggle the visibility of the galaxy image
function showGalaxyImage() {
    var imageDiv = document.getElementById("galaxy-image");
    imageDiv.style.display = imageDiv.style.display === "none" ? "flex" : "none";
}
