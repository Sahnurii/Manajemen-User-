document.addEventListener('DOMContentLoaded', () => {
    const flashDataElement = document.querySelector('.flash-data');

    if (flashDataElement) {
        const flashData = JSON.parse(flashDataElement.getAttribute('data-flashdata'));
        if (flashData && flashData.pesan) {
            Swal.fire({
                title: flashData.pesan,
                text: flashData.aksi,
                icon: flashData.tipe,
                confirmButtonText: 'OK'
            });
        }
    }
});


$('.tombol-hapus').on('click', function (e) {

    e.preventDefault();
    const href = $(this).attr('href');
    Swal.fire({
        title: "Apakah Anda Yakin?",
        text: "",
        icon: "warning",
        showCancelButton: true,
        confirmButtonColor: "#3085d6",
        cancelButtonColor: "#d33",
        confirmButtonText: "Hapus Data!"
    }).then((result) => {
        if (result.isConfirmed) {
            document.location.href = href;
        }
    });
});

document.addEventListener('DOMContentLoaded', () => {
    const logoutBtn = document.querySelector('.logout-btn');
    if (logoutBtn) {
        logoutBtn.addEventListener('click', (e) => {
            e.preventDefault();
            const logoutUrl = logoutBtn.getAttribute('data-url');

            Swal.fire({
                title: 'Yakin ingin logout?',
                text: 'Sesi Anda akan diakhiri.',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Ya, logout!',
                cancelButtonText: 'Batal'
            }).then((result) => {
                if (result.isConfirmed) {
                    window.location.href = logoutUrl;
                }
            });
        });
    }
});

