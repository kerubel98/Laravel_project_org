<div class="flex flex-col w-full justify-start relative">
    <span id="response-message" class="hidden max-w-xl"></span>
    <form class="self-start mt-10 sticky top-0 w-full flex items-center justify-evenly space-x-4 px-4" id="email-config-form">

        @csrf
        <div class="min-w-96">
            <input type="email" id="email" name="email" class="w-full bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block  p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500" placeholder="name@example.com" required />
        </div>
        <div class="hidden">
            <input type="text" id="provider" name="provider">
            <input type="text" id="org" name="org" value="{{$org->id}}">
        </div>
        <div class="mt-auto">
            <div class="flex">
                <button id="provider-button" data-dropdown-toggle="dropdown-providers" data-dropdown-placement="bottom" data-dropdown-offset-skidding="30" class="shrink-0 z-10 inline-flex items-center py-2.5 px-4 text-sm font-medium text-center text-gray-500 bg-gray-100 border border-gray-300 rounded-s-lg hover:bg-gray-200 focus:ring-4 focus:outline-none focus:ring-gray-100 dark:bg-gray-700 dark:hover:bg-gray-600 dark:focus:ring-gray-700 dark:text-white dark:border-gray-600" type="button">
                    <span id="selected-provider-icon" class="h-4 w-4 me-2">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none">
                            <path fill="#EA4335" d="M5.266 9.765A7.077 7.077 0 0 1 12 4.909c1.69 0 3.218.6 4.418 1.582L19.91 3C17.782 1.145 15.055 0 12 0 7.27 0 3.198 2.698 1.24 6.65l4.026 3.115z"/>
                            <path fill="#34A853" d="M16.04 18.013c-1.09.703-2.474 1.078-4.04 1.078a7.077 7.077 0 0 1-6.723-4.823l-4.04 3.067A11.965 11.965 0 0 0 12 24c2.933 0 5.735-1.043 7.834-3l-3.793-2.987z"/>
                            <path fill="#FBBC05" d="M19.834 21c2.195-2.048 3.62-5.096 3.62-9 0-.71-.109-1.473-.272-2.182H12v4.637h6.436c-.317 1.559-1.17 2.766-2.395 3.558L19.834 21z"/>
                            <path fill="#4285F4" d="M5.277 14.268A7.12 7.12 0 0 1 4.909 12c0-.782.125-1.533.357-2.235L1.24 6.65A11.934 11.934 0 0 0 0 12c0 1.92.445 3.73 1.237 5.335l4.04-3.067z"/>
                        </svg>
                    </span>
                    <span id="selected-provider-text">Gmail</span>
                    <svg class="w-2.5 h-2.5 ms-2.5" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 10 6">
                        <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m1 1 4 4 4-4"/>
                    </svg>
                </button>
                <div id="dropdown-providers" class="z-10 hidden bg-white divide-y divide-gray-100 rounded-lg shadow-lg w-44 dark:bg-gray-700">
                    <ul class="py-2 text-sm text-gray-700 dark:text-gray-200" aria-labelledby="provider-button">
                        <li>
                            <button type="button" class="inline-flex w-full px-4 py-2 text-sm text-gray-700 hover:bg-gray-100 dark:text-gray-400 dark:hover:bg-gray-600 dark:hover:text-white" data-provider="gmail" onclick="selectProvider('gmail', '#EA4335', '#34A853', '#FBBC05', '#4285F4')">
                                <div class="inline-flex items-center">
                                    <svg class="h-4 w-4 me-2" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                        <path fill="#EA4335" d="M5.266 9.765A7.077 7.077 0 0 1 12 4.909c1.69 0 3.218.6 4.418 1.582L19.91 3C17.782 1.145 15.055 0 12 0 7.27 0 3.198 2.698 1.24 6.65l4.026 3.115z"/>
                                        <path fill="#34A853" d="M16.04 18.013c-1.09.703-2.474 1.078-4.04 1.078a7.077 7.077 0 0 1-6.723-4.823l-4.04 3.067A11.965 11.965 0 0 0 12 24c2.933 0 5.735-1.043 7.834-3l-3.793-2.987z"/>
                                        <path fill="#FBBC05" d="M19.834 21c2.195-2.048 3.62-5.096 3.62-9 0-.71-.109-1.473-.272-2.182H12v4.637h6.436c-.317 1.559-1.17 2.766-2.395 3.558L19.834 21z"/>
                                        <path fill="#4285F4" d="M5.277 14.268A7.12 7.12 0 0 1 4.909 12c0-.782.125-1.533.357-2.235L1.24 6.65A11.934 11.934 0 0 0 0 12c0 1.92.445 3.73 1.237 5.335l4.04-3.067z"/>
                                    </svg>
                                    Gmail
                                </div>
                            </button>
                        </li>
                        <li>
                            <button type="button" class="inline-flex w-full px-4 py-2 text-sm text-gray-700 hover:bg-gray-100 dark:text-gray-400 dark:hover:bg-gray-600 dark:hover:text-white" data-provider="microsoft" onclick="selectProvider('microsoft', '#F35325', '#81BC06', '#05A6F0', '#FFBA08')">
                                <div class="inline-flex items-center">
                                    <svg class="h-4 w-4 me-2" viewBox="0 0 23 23" xmlns="http://www.w3.org/2000/svg">
                                        <path fill="#F35325" d="M1 1h10v10H1z"/>
                                        <path fill="#81BC06" d="M12 1h10v10H12z"/>
                                        <path fill="#05A6F0" d="M1 12h10v10H1z"/>
                                        <path fill="#FFBA08" d="M12 12h10v10H12z"/>
                                    </svg>
                                    Microsoft
                                </div>
                            </button>
                        </li>
                        <li>
                            <button type="button" class="inline-flex w-full px-4 py-2 text-sm text-gray-700 hover:bg-gray-100 dark:text-gray-400 dark:hover:bg-gray-600 dark:hover:text-white" data-provider="zoho" onclick="selectProvider('zoho', '#CC0000', '#CC0000', '#CC0000', '#CC0000')">
                                <div class="inline-flex items-center">
                                    <svg class="h-4 w-4 me-2" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                                        <rect x="2" y="2" width="15" height="15" rx="4" fill="white" stroke="url(#gradient)" stroke-width="4"/>
                                        <defs>
                                            <linearGradient id="gradient" x1="0%" y1="0%" x2="100%" y2="100%">
                                                <stop offset="0%" stop-color="#34A853"/>
                                                <stop offset="25%" stop-color="#EA4335"/>
                                                <stop offset="50%" stop-color="#FBBC05"/>
                                                <stop offset="75%" stop-color="#4285F4"/>
                                            </linearGradient>
                                        </defs>
                                    </svg>
                                    Zoho Mail
                                </div>
                            </button>
                        </li>
                        <li>
                            <button type="button" class="inline-flex w-full px-4 py-2 text-sm text-gray-700 hover:bg-gray-100 dark:text-gray-400 dark:hover:bg-gray-600 dark:hover:text-white" data-provider="github" onclick="selectProvider('github', '#181717', '#181717', '#181717', '#181717')">
                                <div class="inline-flex items-center">
                                    <svg class="h-4 w-4 me-2" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                        <path fill="#181717" d="M12 .297c-6.63 0-12 5.373-12 12 0 5.303 3.438 9.8 8.205 11.385.6.113.82-.258.82-.577 0-.285-.01-1.04-.015-2.04-3.338.724-4.042-1.61-4.042-1.61C4.422 18.07 3.633 17.7 3.633 17.7c-1.087-.744.084-.729.084-.729 1.205.084 1.838 1.236 1.838 1.236 1.07 1.835 2.809 1.305 3.495.998.108-.776.417-1.305.76-1.605-2.665-.3-5.466-1.332-5.466-5.93 0-1.31.465-2.38 1.235-3.22-.135-.303-.54-1.523.105-3.176 0 0 1.005-.322 3.3 1.23.96-.267 1.98-.399 3-.405 1.02.006 2.04.138 3 .405 2.28-1.552 3.285-1.23 3.285-1.23.645 1.653.24 2.873.12 3.176.765.84 1.23 1.91 1.23 3.22 0 4.61-2.805 5.625-5.475 5.92.42.36.81 1.096.81 2.22 0 1.606-.015 2.896-.015 3.286 0 .315.21.69.825.57C20.565 22.092 24 17.592 24 12.297c0-6.627-5.373-12-12-12"/>
                                    </svg>
                                    GitHub
                                </div>
                            </button>
                        </li>
                    </ul>
                </div>
                <label for="purpose" class="sr-only">Choose a purpose</label>
                <select id="purpose" name="purpose" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-e-lg border-s-gray-100 dark:border-s-gray-700 border-s-2 focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500">
                    <option selected value="">Choose a purpose</option>
                    <option value="general">General</option>
                    <option value="services">Services</option>
                    <option value="feedback">Feedback</option>
                </select>
            </div>
        </div>
        <button type="submit" class=" self-end text-white mt-auto bg-indigo-500 hover:bg-blue-800 focus:ring-4 focus:outline-none focus:ring-blue-300 font-medium rounded-lg text-sm w-full sm:w-auto px-5 py-2.5 text-center dark:bg-blue-600 dark:hover:bg-blue-700 dark:focus:ring-blue-800">Add</button>
    </form>

    <script>
        document.getElementById('provider').value = 'gmail';
        function selectProvider(providerName, color1, color2, color3, color4)
        {
            document.getElementById('provider').value = providerName;
            document.getElementById('selected-provider-text').textContent =
                providerName.charAt(0).toUpperCase() + providerName.slice(1);
            const iconContainer = document.getElementById('selected-provider-icon');
            iconContainer.innerHTML = '';
            let iconSvg;
            switch(providerName) {
                case 'gmail':
                    iconSvg = `
                              <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none">
                                <path fill="#EA4335" d="M5.266 9.765A7.077 7.077 0 0 1 12 4.909c1.69 0 3.218.6 4.418 1.582L19.91 3C17.782 1.145 15.055 0 12 0 7.27 0 3.198 2.698 1.24 6.65l4.026 3.115z"/>
                                <path fill="#34A853" d="M16.04 18.013c-1.09.703-2.474 1.078-4.04 1.078a7.077 7.077 0 0 1-6.723-4.823l-4.04 3.067A11.965 11.965 0 0 0 12 24c2.933 0 5.735-1.043 7.834-3l-3.793-2.987z"/>
                                <path fill="#FBBC05" d="M19.834 21c2.195-2.048 3.62-5.096 3.62-9 0-.71-.109-1.473-.272-2.182H12v4.637h6.436c-.317 1.559-1.17 2.766-2.395 3.558L19.834 21z"/>
                                <path fill="#4285F4" d="M5.277 14.268A7.12 7.12 0 0 1 4.909 12c0-.782.125-1.533.357-2.235L1.24 6.65A11.934 11.934 0 0 0 0 12c0 1.92.445 3.73 1.237 5.335l4.04-3.067z"/>
                              </svg>`;
                    break;
                case 'microsoft':
                    iconSvg = `
                          <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 23 23">
                            <path fill="#F35325" d="M1 1h10v10H1z"/>
                            <path fill="#81BC06" d="M12 1h10v10H12z"/>
                            <path fill="#05A6F0" d="M1 12h10v10H1z"/>
                            <path fill="#FFBA08" d="M12 12h10v10H12z"/>
                          </svg>`;
                    break;
                case 'zoho':
                    iconSvg = `
                         <svg class="h-4 w-4 me-2" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                                        <rect x="2" y="2" width="15" height="15" rx="4" fill="white" stroke="url(#gradient)" stroke-width="4"/>
                                        <defs>
                                            <linearGradient id="gradient" x1="0%" y1="0%" x2="100%" y2="100%">
                                                <stop offset="0%" stop-color="#34A853"/>
                                                <stop offset="25%" stop-color="#EA4335"/>
                                                <stop offset="50%" stop-color="#FBBC05"/>
                                                <stop offset="75%" stop-color="#4285F4"/>
                                            </linearGradient>
                                        </defs>
                                    </svg>`;
                    break;
                case 'github':
                    iconSvg = `
                          <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24">
                            <path fill="#181717" d="M12 .297c-6.63 0-12 5.373-12 12 0 5.303 3.438 9.8 8.205 11.385.6.113.82-.258.82-.577 0-.285-.01-1.04-.015-2.04-3.338.724-4.042-1.61-4.042-1.61C4.422 18.07 3.633 17.7 3.633 17.7c-1.087-.744.084-.729.084-.729 1.205.084 1.838 1.236 1.838 1.236 1.07 1.835 2.809 1.305 3.495.998.108-.776.417-1.305.76-1.605-2.665-.3-5.466-1.332-5.466-5.93 0-1.31.465-2.38 1.235-3.22-.135-.303-.54-1.523.105-3.176 0 0 1.005-.322 3.3 1.23.96-.267 1.98-.399 3-.405 1.02.006 2.04.138 3 .405 2.28-1.552 3.285-1.23 3.285-1.23.645 1.653.24 2.873.12 3.176.765.84 1.23 1.91 1.23 3.22 0 4.61-2.805 5.625-5.475 5.92.42.36.81 1.096.81 2.22 0 1.606-.015 2.896-.015 3.286 0 .315.21.69.825.57C20.565 22.092 24 17.592 24 12.297c0-6.627-5.373-12-12-12"/>
                          </svg>`;
                    break;
            }
            iconContainer.innerHTML = iconSvg;
            document.getElementById('dropdown-providers').classList.add('hidden');
        }


        document.getElementById('email-config-form').addEventListener('submit', function(e) {
                e.preventDefault();

                token = document.querySelector('input[name="_token"]').value;

                const formData = {
                    organization: document.getElementById('org').value,
                    email: document.getElementById('email').value,
                    provider: document.getElementById('provider').value,
                    purpose: document.getElementById('purpose').value,
                    'config':'mail',
                    _token:token
                };
                const submitBtn = e.target.querySelector('button[type="submit"]');
                const originalBtnText = submitBtn.textContent;
                submitBtn.innerHTML = `
                    <svg aria-hidden="true" class="w-4 h-4 me-2 text-white animate-spin" viewBox="0 0 100 101" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M100 50.5908C100 78.2051 77.6142 100.591 50 100.591C22.3858 100.591 0 78.2051 0 50.5908C0 22.9766 22.3858 0.59082 50 0.59082C77.6142 0.59082 100 22.9766 100 50.5908ZM9.08144 50.5908C9.08144 73.1895 27.4013 91.5094 50 91.5094C72.5987 91.5094 90.9186 73.1895 90.9186 50.5908C90.9186 27.9921 72.5987 9.67226 50 9.67226C27.4013 9.67226 9.08144 27.9921 9.08144 50.5908Z" fill="#E5E7EB"/>
                        <path d="M93.9676 39.0409C96.393 38.4038 97.8624 35.9116 97.0079 33.5539C95.2932 28.8227 92.871 24.3692 89.8167 20.348C85.8452 15.1192 80.8826 10.7238 75.2124 7.41289C69.5422 4.10194 63.2754 1.94025 56.7698 1.05124C51.7666 0.367541 46.6976 0.446843 41.7345 1.27873C39.2613 1.69328 37.813 4.19778 38.4501 6.62326C39.0873 9.04874 41.5694 10.4717 44.0505 10.1071C47.8511 9.54855 51.7191 9.52689 55.5402 10.0491C60.8642 10.7766 65.9928 12.5457 70.6331 15.2552C75.2735 17.9648 79.3347 21.5619 82.5849 25.841C84.9175 28.9121 86.7997 32.2913 88.1811 35.8758C89.083 38.2158 91.5421 39.6781 93.9676 39.0409Z" fill="currentColor"/>
                     </svg>`;
            submitBtn.disabled = true;
            let popup = null;
            fetch('/initiate-oauth', {
                type: 'post',
                method:'post',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                },
                body: JSON.stringify(formData)
                })
                .then(response => {
                    if (!response.ok) {
                        throw new Error('Network response was not ok');
                    }
                    return response.json();
                }).then(data => {
                    if (data.auth_url) {
                        const width = 600;
                        const height = 600;
                        const left = (screen.width - width) / 2;
                        const top = (screen.height - height) / 2;
                        const popup = window.open(
                            data.auth_url,
                            'OAuthPopup',
                            `width=${width},height=${height},left=${left},top=${top}`
                        );
                        if (!popup || popup.closed || typeof popup.closed === 'undefined') {
                            throw new Error('Popup blocked! Please allow popups for this site.');
                        }
                        const checkPopup = setInterval(() => {
                            if (popup.closed) {
                                clearInterval(checkPopup);
                                showResponseMessage('OAuth flow completed!', 'success');
                            }
                        }, 500);
                    }else if (data.kill_popup)
                    {
                        if (popup && !popup.closed) {
                            popup.close();
                            showResponseMessage('Operation completed successfully!', 'success');
                        }
                    }
                    else {
                        throw new Error('No authentication URL received from server');
                    }
                    })
                .catch(error => {
                    showResponseMessage('Error saving configuration: ' + error.message, 'error');
                })
                .finally(() => {
                submitBtn.textContent = originalBtnText;
                submitBtn.disabled = false;
                popup.close()
            });
        });

        // Function to show response messages
        function showResponseMessage(message, type) {
            const responseDiv = document.getElementById('response-message');
            responseDiv.textContent = message;
            responseDiv.className = `mt-4 p-4 rounded-lg ${type === 'success' ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800'}`;
            responseDiv.classList.remove('hidden');
            setTimeout(() => {
                responseDiv.classList.add('hidden');
            }, 50000);
        }
    </script>
</div>
