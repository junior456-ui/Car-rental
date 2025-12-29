// Recherche instantanée
document.getElementById("search").addEventListener("keyup", () => {
    let searchVal = document.getElementById("search").value.toLowerCase();
    document.querySelectorAll("#messagesTable tbody tr").forEach(row => {
        row.style.display = row.innerText.toLowerCase().includes(searchVal) ? "" : "none";
    });
});

// Animation lignes
document.querySelectorAll("#messagesTable tbody tr").forEach((row,i)=>{
    row.style.opacity="0";
    setTimeout(()=>{row.style.transition="0.4s";row.style.opacity="1";}, i*80);
});

// Modal
function viewMessage(msg){
    document.getElementById("m_name").innerText = msg.client_name;
    document.getElementById("m_phone").innerText = msg.phone;
    document.getElementById("m_address").innerText = msg.address;
    document.getElementById("m_date").innerText = msg.created_at;
    document.getElementById("m_message").innerText = msg.message;
    document.getElementById("modal").style.display = "flex";
}
function closeModal(){ document.getElementById("modal").style.display="none"; }

// Export PDF
function exportPDF(){ window.open("messages_pdf.php","_blank"); }

// Export Excel simple (CSV)
function exportExcel(){
    let csv = [];
    let rows = document.querySelectorAll("#messagesTable tr");
    rows.forEach(row=>{
        let cols = row.querySelectorAll("td,th");
        let rowData = [];
        cols.forEach(col=>rowData.push(col.innerText.replace(/\n/g,'')));
        csv.push(rowData.join(","));
    });
    let csvFile = new Blob([csv.join("\n")], {type:"text/csv"});
    let a = document.createElement("a");
    a.download="feedback_clients.csv";
    a.href=window.URL.createObjectURL(csvFile);
    a.click();
}

// Bouton retour
document.getElementById("backButton").addEventListener("click", () => {
    window.history.back(); // revient à la page précédente
});
