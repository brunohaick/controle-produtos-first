<div class="modal-delete d-none">
    <div class="bg-white card p-4">
        <p id='msg' class="fs-5"></p>
        <div>
            <form id="delete-form" method="POST">
                @csrf
                @method('DELETE')
                <button type="submit" class="col-12 btn btn-outline-danger me-5 mt-3">Sim</button>
            </form>
            <a class="cancel col-3 btn btn-outline-semas mt-3">Não</a>
        </div>
    </div>
</div>

<script>
    function modalDelete(arr) {
        id = arr['id'];
        message = arr['message'];
        route = arr['route']

        $('#msg').text(message);
        $('#delete-form').attr('action', route);
        $('.modal-delete').removeClass('d-none');
    }

    $('.modal-delete .cancel').on('click', function() {
        $('.modal-delete').addClass('d-none')
    })
</script>
