# IPT 2 Week 3 Lab: Mini User Directory

**Student:** Chelsea Ham L. Anga-angan
**Section:** 3A

## Run the project

1. Rename this folder to `ipt2-week3-lab-yourlastname` (replace `yourlastname`).
2. Copy the folder into `C:\xampp\htdocs\`.
3. Start **Apache** in the XAMPP Control Panel. MySQL is not needed.
4. Open `http://localhost/ipt2-week3-lab-yourlastname/users.php` in a browser.
5. The computer needs internet access. PHP's cURL extension must be enabled in XAMPP.

## Pages

- `users.php` loads all users and shows their API name, email, city, and company. Select a name to see that user's posts.
- `posts.php?userId=1` loads one user's posts and displays their name, with a friendly message if there are no posts or no user was selected.
- `newpost.php` sends a JSON POST request and displays the API response.

JSONPlaceholder simulates POST requests. A successful response does not save the post permanently.

## Part 3 test results

The messages below are expected from the code. Run each check in XAMPP and confirm or correct the result column before submitting:

| Test | Steps | Result |
|---|---|---|
| Wrong URL | Temporarily change `/users` to `/userz` in `users.php`, then reload | Expected: API returned status 404 |
| No internet | Turn off Wi-Fi and reload `users.php` | Expected: could not reach API, status 0 |
| User with no posts | Open `posts.php?userId=999` | Expected: This user has no posts. |
| No user ID | Open `posts.php` | Expected: No user selected. |

Change the URL back after the wrong URL test. The expected results are not a substitute for running the checks; confirm each one and update the table with what you observed.

## Screenshots to add

Save screenshots in this folder and list them here:

- `users.png` - directory with Company column and clickable names
- `posts-user-1.png` and `posts-user-999.png` - posts and empty state
- `newpost-success.png` - successful response showing status 201
- `friendly-error.png` - one friendly error message

## Before submitting

- Replace the name and section placeholders at the top of this file.
- Run and confirm all four Part 3 checks above.
- Add the requested screenshots and update the screenshot list if you use different filenames.
- Push the project folder to GitHub and submit its repository link in the LMS.

## Submission

After completing the checklist, push this folder to GitHub. Submit the repository link and this completed README in the LMS, along with the screenshots above.
