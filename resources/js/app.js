//<script>
document.querySelector('input[name="photo"]').addEventListener('change', function () {
    if (this.files[0] && this.files[0].size > 2 * 1024 * 1024) {
        alert('The photo must not be larger than 2 MB.');
        this.value = '';
    }
});
</script>
