document.addEventListener('DOMContentLoaded', function () {
    const select = document.getElementById('select');
    const link = document.getElementById('sort-link');

    if (select && link) {
        if (select.dataset.view === 'contact-view') {
            link.href = `/contact/view/${select.dataset.contactid}/`;
        } else {
            link.href = `/${select.dataset.module}`;
        }

        select.addEventListener('change', function () {
            if (select.dataset.view === 'contact-view') {
                if (select.value !== 'default') {
                    link.href = `/contact/view/${select.dataset.contactid}/sort/${select.value}/`;
                } else {
                    link.href = `/contact/view/${select.dataset.contactid}/`;
                }
            } else {
                if (select.value !== 'default') {
                    link.href = `/${select.dataset.module}/sort/${select.value}/`;
                } else {
                    link.href = `/${select.dataset.module}/`;
                }
            }
        });
    }

    const menuBtn = document.getElementById('menuBtn');
    const menuBox = document.getElementById('menuBox');

    if (menuBtn && menuBox) {
        menuBtn.addEventListener('click', function () {
            menuBtn.classList.toggle('active');
            menuBox.classList.toggle('active');
        });

        const menuItems = document.querySelectorAll('.menu__item');
        menuItems.forEach(item => {
            item.addEventListener('click', function () {
                menuBtn.classList.remove('active');
                menuBox.classList.remove('active');
            });
        });
    }

    const gallery = document.querySelector('.gallery');
    if (gallery) {
        const images = gallery.querySelectorAll('img');

        images.forEach(img => {
            img.addEventListener('mouseover', function () {
                images.forEach(otherImg => {
                    if (otherImg !== img) {
                        otherImg.classList.add('dim');
                    }
                });
            });

            img.addEventListener('mouseout', function () {
                images.forEach(otherImg => {
                    if (otherImg !== img) {
                        otherImg.classList.remove('dim');
                    }
                });
            });

            img.addEventListener('focus', function () {
                images.forEach(otherImg => {
                    if (otherImg !== img) {
                        otherImg.classList.add('dim');
                    }
                });
            });

            img.addEventListener('blur', function () {
                images.forEach(otherImg => {
                    if (otherImg !== img) {
                        otherImg.classList.remove('dim');
                    }
                });
            });
        });
    }
    const commentForm = document.querySelector('.comment-form form');

    if (commentForm) {
        commentForm.addEventListener('submit', function (event) {
            event.preventDefault();

            const formData = new FormData(commentForm);

            fetch('/comments/add', {
                method: 'POST',
                body: formData,
            })
                .then(response => response.text())
                .then(text => {
                    console.log('Raw response:', text);
                    try {
                        return JSON.parse(text);
                    } catch (error) {
                        console.error('JSON parsing error:', error);
                        throw new Error('Server returned invalid JSON');
                    }
                })
                .then(data => {
                    if (data.success) {
                        location.reload();
                    } else {
                        alert(data.message);
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    alert('An error occurred. Please try again later.');
                });
        });
    }
    const deleteButtons = document.querySelectorAll('.comment-item .delete');

    deleteButtons.forEach(button => {
        button.addEventListener('click', function (event) {
            event.preventDefault();

            const commentItem = button.closest('.comment-item');
            const formData = new FormData();
            formData.append('comment_id', button.dataset.commentId);

            fetch(`/comments/delete/${button.dataset.commentId}`, {
                method: 'POST',
                body: formData,
            })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        commentItem.remove();
                    } else {
                        alert(data.message);
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    alert('An error occurred. Please try again later.');
                });
        });
    });

});
