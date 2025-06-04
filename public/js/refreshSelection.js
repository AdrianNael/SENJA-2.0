function refreshSelection(select, link) {
    select.find('option').not(':first, :nth-child(2)').remove();

    $.ajax({
        url: link,
        type: 'GET',
        data: {},
        success: function(response) {

            response.forEach(element => {
                let option = "<option value='" + element.id + "'>" + element.nama +"</option>";
                select.find('option:nth-child(2)').after(option);
            });
        }
    });
}