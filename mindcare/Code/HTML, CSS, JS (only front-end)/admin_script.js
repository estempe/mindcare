document.addEventListener('DOMContentLoaded', function() {
    
    const emergencyForm = document.getElementById('emergencyForm');
    const emergencyTableBody = document.querySelector('#emergencyTable tbody');

    if (emergencyForm && emergencyTableBody) {
        emergencyForm.addEventListener('submit', function(e) {
            e.preventDefault(); 
            const name = document.getElementById('emName').value;
            const number = document.getElementById('emNumber').value;
            const type = document.getElementById('emType').value;

            if(name === "" || number === "" || type === "Pilih Tipe Layanan...") {
                alert("Mohon lengkapi semua data!");
                return;
            }

            const newRow = document.createElement('tr');
            newRow.innerHTML = `
                <td>${name}</td>
                <td style="color:#ef5350; font-weight:bold;">${number}</td>
                <td>${type}</td>
                <td>
                    <button class="btn btn-outline btn-delete-row" style="padding: 5px 10px;">
                        <i class="fas fa-trash"></i>
                    </button>
                </td>
            `;

            emergencyTableBody.appendChild(newRow);

            emergencyForm.reset();
            alert(`Kontak "${name}" berhasil ditambahkan!`);
        });

        emergencyTableBody.addEventListener('click', function(e) {
            if (e.target.closest('.btn-delete-row')) {
                if(confirm("Yakin ingin menghapus kontak ini?")) {
                    e.target.closest('tr').remove();
                }
            }
        });
    }

    const formsToSimulate = [
        { id: 'articleForm', msg: 'Artikel berhasil diterbitkan ke halaman Edukasi!' },
        { id: 'forumForm', msg: 'Thread berhasil diposting ke Forum!' }
    ];

    formsToSimulate.forEach(item => {
        const form = document.getElementById(item.id);
        if (form) {
            form.addEventListener('submit', function(e) {
                e.preventDefault();
                alert(item.msg);
                form.reset();
            });
        }
    });


    const counselingTable = document.getElementById('counselingTable');
    
    if (counselingTable) {
        counselingTable.addEventListener('click', function(e) {
            const target = e.target;
            
            if (target.closest('.btn-accept')) {
                const row = target.closest('tr');
                const actionCell = row.querySelector('td:last-child');
                
                actionCell.innerHTML = `<span class="status-badge" style="background:#e8f5e9; color:green;">Jadwal Terkonfirmasi</span>`;
                alert("Permintaan konseling diterima!");
            }

            if (target.closest('.btn-reject')) {
                if(confirm("Tolak permintaan konseling ini?")) {
                    const row = target.closest('tr');
                    row.style.opacity = '0.5'; 
                    setTimeout(() => row.remove(), 500); 
                }
            }
        });
    }

});