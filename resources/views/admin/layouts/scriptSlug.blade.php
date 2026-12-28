<script>
    // Wait for DOMContentLoaded: this partial is rendered inside the page content,
    // before the layout loads jQuery at the bottom of the body.
    document.addEventListener('DOMContentLoaded', function() {
        $("#title" + {{ $key }}).on('keyup', function() {
            var Text = $(this).val();
            Text = Text.toLowerCase();
            Text = Text.replace(/[^a-zA-Z0-9ء-ي]+/g, '-');
            $("#slug" + {{ $key }}).val(Text);
        });

        $("#slug" + {{ $key }}).on('keyup', function() {
            var Text = $(this).val();
            Text = Text.toLowerCase();
            Text = Text.replace(/[^a-zA-Z0-9ء-ي]+/g, '-');
            $("#slug" + {{ $key }}).val(Text);
        });
    });
</script>
