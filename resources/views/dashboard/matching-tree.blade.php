<div
    id="matching-tree"
    class="matching-tree overflow-auto"
    data-user-id="{{ $user->getKey() }}"
    data-view-url="https://gsihomeshop.com/core-api/matching/user_matching_view_format.php"
    data-update-url="https://gsihomeshop.com/core-api/matching/user_matching_get_counting.php"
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
                    'Content-Type': 'application/x-www-form-urlencoded',
                },
                body,
            })
                .then((response) => {
                    if (! response.ok) {
                        throw new Error('Matching tree failed');
                    }

                    return response.text();
                })
                .then((html) => {
                    matchingTree.innerHTML = html.trim() === ''
                        ? '<p class="text-secondary mb-0">No matching team was returned.</p>'
                        : html;
                    matchingTree.querySelectorAll('img').forEach((image) => {
                        const source = image.getAttribute('src') ?? '';

                        if (source.startsWith('/')) {
                            image.src = 'https://gsihomeshop.com' + source;
                        }
                    });
                    runScripts(matchingTree);
                })
                .catch(() => {
                    matchingTree.textContent = 'The matching team could not be loaded.';
                });
        };

        window.open_userdetils = (userId) => {
            loadMatchingTree(userId);
        };

        loadMatchingTree(matchingTree.dataset.userId);
    </script>
@endpush
