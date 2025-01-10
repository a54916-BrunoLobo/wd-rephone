document.getElementById('profilePictureInput').addEventListener('change', function () {
    console.log('Evento de mudança acionado!'); // Adicione este log
    const file = this.files[0];
    if (!file) return;

    console.log('Arquivo selecionado:', file.name);

    const formData = new FormData();
    formData.append('profile_picture', file);

    fetch('/site/upload-profile-picture', {
        method: 'POST',
        body: formData,
        headers: {
            'X-CSRF-Token': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
        },
    })
    
    .then(response => response.json())
    .then(data => {
        console.log('Resposta do Servidor:', data);
        if (data.success) {
            document.getElementById('profilePicture').src = data.profile_picture_url;
        } else {
            console.error('Erro do Servidor:', data.message, data);
            alert('Erro ao atualizar a foto de perfil: ' + data.message);
        }
    })
    .catch(error => console.error('Erro de Conexão:', error));
});
