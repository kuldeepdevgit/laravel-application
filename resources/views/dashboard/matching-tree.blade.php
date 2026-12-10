<div
    id="matching-tree"
    class="matching-tree overflow-auto"
    data-user-id="{{ $user->getKey() }}"
    data-view-url="https://www.gsihomeshop.com/core-api/matching/user_matching_view_format.php"
    data-update-url="https://www.gsihomeshop.com/core-api/matching/user_matching_get_counting.php"
>
    <p class="text-secondary mb-0">Loading your team.</p>
</div>

@push('scripts')
    <script>
        const matchingTree = document.getElementById('matching-tree');

        const runScripts = (root) => {
            root.querySelectorAll('script').forEach((oldScript) => {
                const script = document.createElement('script');
                script.text = oldScript.textContent ?? '';
                oldScript.replaceWith(script);
            });
        };

        window.callajax = (url, payload) => {
            const body = new URLSearchParams();
            body.set('data', payload);

            fetch(url, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded',
                },
                body,
            });
        };

        const loadMatchingTree = (userId) => {
            const body = new URLSearchParams();
            body.set('user_id', String(userId));
            body.set('update_matching_team_url', matchingTree.dataset.updateUrl ?? '');

            matchingTree.textContent = 'Loading your team.';

            fetch(matchingTree.dataset.viewUrl, {
                method: 'POST',
                headers: {
                    'Accept': 'text/html',
                    'Content-Type': 'application/x-www-form-urlencoded',
                },
                body,
            })
                .then((response) => response.text())
                .then((html) => {
                    matchingTree.innerHTML = html.trim() === ''
                        ? '<p class="text-secondary mb-0">No matching team was returned.</p>'
                        : html;
                    matchingTree.querySelectorAll('img').forEach((image) => {
                        const source = image.getAttribute('src') ?? '';

                        if (source.startsWith('/')) {
                            image.src = window.location.origin + source;
                        }
                    });
                    matchingTree.querySelectorAll('a[page_link]').forEach((link) => {
                        const pageLink = link.getAttribute('page_link') ?? '';
                        const memberId = new URLSearchParams(pageLink.split('?')[1] ?? '').get('user_id');

                        if (memberId && memberId !== '0') {
                            link.href = '/dashboard/matching-tree?user_id=' + encodeURIComponent(memberId);
                        }
                    });
                    const rootImage = matchingTree.querySelector('img');

                    if (rootImage && ! rootImage.closest('a')) {
                        const rootLink = document.createElement('a');
                        rootLink.href = '/dashboard/matching-tree?user_id=' + encodeURIComponent(userId);
                        rootImage.replaceWith(rootLink);
                        rootLink.appendChild(rootImage);
                    }
                    runScripts(matchingTree);
                })
                .catch(() => {
                    matchingTree.textContent = 'The matching team could not be loaded.';
                });
        };

        window.open_userdetils = (userId) => {
            window.location.assign('/dashboard/matching-tree?user_id=' + encodeURIComponent(userId));
        };

        const urlUserId = new URLSearchParams(window.location.search).get('user_id');
        const userId = urlUserId && /^[1-9]\d*$/.test(urlUserId)
            ? urlUserId
            : matchingTree.dataset.userId;

        loadMatchingTree(userId);
    </script>
@endpush
