// songs.js

// 0️⃣ Navigate to song detail
export function viewSong(songId) {
    // Save the selected song ID to localStorage
    localStorage.setItem("songId", songId);
    // Redirect to the song detail page
    window.location.href = "song-detail.html"; // adjust page name if needed
}

// 1️⃣ Add new song (send JSON, no files)
export async function addSong(e) {
    e.preventDefault();

    const addSongForm = document.getElementById("addSongForm");
    const addSongMsg = document.getElementById("add-song-msg");

    const title = document.getElementById("title").value.trim();
    const artist = document.getElementById("artist").value.trim();
    const genre = document.getElementById("genre").value.trim();
    const urlInput = document.getElementById("url").value.trim();

    if (!title || !artist || !genre || !urlInput) {
        addSongMsg.innerText = "All fields are required!";
        return;
    }

    const formData = new FormData();
    formData.append("title", title);
    formData.append("artist", artist);
    formData.append("genre", genre);
    formData.append("url", urlInput);
    formData.append("user_id", 1); // temporary user_id for testing

    try {
        const response = await fetch('/montemusic/api/songs/create.php', {
            method: 'POST',
            body: formData
        });
        const data = await response.json();

        if (data.id) {
            alert("Song added successfully!");
            addSongForm.reset();
            addSongMsg.innerText = "";
        } else {
            addSongMsg.innerText = data.message || "Failed to add song.";
        }
    } catch (err) {
        addSongMsg.innerText = "Error connecting to server.";
        console.error(err);
    }
}
// Attach form listener
const addSongForm = document.getElementById("addSongForm");
addSongForm.addEventListener("submit", addSong);

// 2️⃣ Load all songs
export async function loadSongs() {
    const songsContainer = document.getElementById("songs-list");
    if (!songsContainer) return; // skip if container doesn't exist

    songsContainer.innerHTML = "<p>Loading songs...</p>";

    try {
        const response = await fetch('/montemusic/api/songs/read.php');
        const data = await response.json();

        if (!data.length) {
            songsContainer.innerHTML = "<p>No songs found.</p>";
            return;
        }

        songsContainer.innerHTML = "";

        data.forEach(song => {
            const songCard = document.createElement("div");
            songCard.classList.add("song-card");
            songCard.innerHTML = `
                <h3>${song.title}</h3>
                <p>Artist: ${song.artist}</p>
                <p>Genre: ${song.genre}</p>
                <audio controls src="${song.audio_url || song.url}"></audio>
                <button class="delete-btn" data-id="${song.id}">Delete</button>
                <button onclick="viewSong(${song.id})">View Details</button>
            `;
            songsContainer.appendChild(songCard);
        });

        // Attach delete handlers
        document.querySelectorAll(".delete-btn").forEach(btn => {
            btn.addEventListener("click", async () => {
                const songId = btn.dataset.id;
                if (!confirm("Are you sure you want to delete this song?")) return;

                try {
                    const res = await fetch('/montemusic/api/songs/delete.php', {
                        method: 'POST',
                        body: JSON.stringify({ id: songId }),
                        headers: { 'Content-Type': 'application/json' }
                    });
                    const result = await res.json();
                    alert(result.message);
                    loadSongs(); // reload after deletion
                } catch (err) {
                    alert("Error deleting song.");
                    console.error(err);
                }
            });
        });

    } catch (err) {
        songsContainer.innerHTML = "<p>Error loading songs.</p>";
        console.error(err);
    }
}

// Expose viewSong to window for inline onclick
window.viewSong = viewSong;
