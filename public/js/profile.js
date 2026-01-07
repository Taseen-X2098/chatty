document.addEventListener('DOMContentLoaded', function() {
  const headers = {
    'X-CSRF-TOKEN': document.getElementsByName('csrf-token')[0].content,
    'Content-Type': 'application/json'
  };

  const add_friend_btn = document.getElementById('add-friend');
  const remove_friend_btn = document.getElementById('remove-friend');
  const cancel_request_btn = document.getElementById('cancel-request');

  [add_friend_btn, cancel_request_btn, remove_friend_btn].forEach(el => {
    el?.addEventListener('click', () => {
      fetch(`/${el.id}`, {
        method: 'post',
        body: `{"friend_id":${el.dataset.id}}`,
        headers
      })
      .then(res => res.text())
      .then(data => console.log(data))
    })
  })

  M.Materialbox.init(document.querySelectorAll('.materialboxed'));
});