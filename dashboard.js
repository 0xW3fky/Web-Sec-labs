async function loadProfile() {
    try {
        const response = await fetch('api/profile.php', {
            method: 'GET',
            credentials: 'include'
        })  ;
        const data = await response.json();
        document.getElementById('profile-section').innerHTML =  `
            <p><strong>Username:</strong> ${data.username}</p>
            <p><strong>API Key:</strong> ${data.api_key}</p>
`;
    } catch (error) {
        document.getElementById('profile-section').innerHTML = 
            '<p style="color:red;">Failed to load profile.</p>';
        console.error('Error loading profile:', error);
    }

}
async function loadNotes() {
    try {
        const response = await fetch('api/notes.php', {
            method: 'GET',
            credentials: 'include'
        });

        const data = await response.json();

        if (data.length === 0) {
            document.getElementById('notes-section').innerHTML = '<p>No notes yet</p>';
            return;
        }

        let html = '<ul>';
        data.forEach(note => {
            html += `<li><strong>${note.title}</strong>: ${note.content}</li>`;
        });
        html += '</ul>';

        document.getElementById('notes-section').innerHTML = html;
    } catch (error) {
        document.getElementById('notes-section').innerHTML = 
            '<p style="color:red;">Failed to load notes .</p>';
        console.error('Error loading notes:', error);


    }
}
document.addEventListener('DOMContentLoaded', () => {
    loadProfile();
    loadNotes();
});