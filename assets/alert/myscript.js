const flashData= $('.flash-data').data('flashdata');
// console.log(flashdata);
if(flashData){
    swal({
        title: 'Data Obat',
        text:'Berhasil'+flashData,
        type:'success'
    });
}
///hapus
$('.tombol-hapus').on('click',function(e){
    e.preventDefault();
    const href =$(this).attr('href');
    swal({
       
            title: 'Apakah anda yakin?',
            text: "Bata akan dihapus!",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#3085d6',
            cancelButtonColor: '#d33',
            confirmButtonText: 'Data terhapus!'
          
    }).then((result) => {
        if (result.value) {
          document.location.href=href;
        }
      })
});