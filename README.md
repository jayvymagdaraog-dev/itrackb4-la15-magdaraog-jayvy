#LA15

1.Your project answered one question last week and a second one this week. Name both questions, say which one your policy answers, and point at the file that answers the other.

Last week answered "Who are you?" using login and the auth middleware in routes/web.php. This week answers "What may you do?" using app/Policies/MoviePolicy.php, which lets only admins add, edit and delete movies.

2.role is not in your User model's $fillable, and yet you set it and saved it in Tinker. Explain why both of those are true, and say what $fillable is actually guarding you against.

$fillable only blocks mass assignment from forms, like User::create($request->all()). In Tinker I set $u->role directly and saved it, so $fillable doesn't stop it. It protects my register form from someone sending role=admin.

3.A signed-in non-admin typing your create address gets a 403. A guest typing the same address gets your login page. Say which layer produced each response, and why the two are deliberately different.

A logged-in non-admin passes the auth middleware but MoviePolicy says no, so they get a 403. A guest is stopped by the auth middleware first and sent to the login page. The guest needs to log in, while the non-admin is already logged in but not allowed.

4.Your list and detail pages are still open to everybody, and your policy says so. Explain why that is a decision and not something you forgot.

viewAny() and view() return true on purpose because anyone should be able to browse my movie list and details. Only adding, editing and deleting is for the admin.

5.The same rule is read by your controller and by your list page. What would go wrong if you had written that role check in both places by hand instead of in a policy?

MovieController and movies/index.blade.php both read the same MoviePolicy. If I wrote the role check in both places, I might update one and forget the other, so the button and the real permission wouldn't match.

6.What does SESSION_LIFETIME count, what does it not count, and why was there no warning before you found yourself logged out?

SESSION_LIFETIME counts idle minutes, not total time since login. There was no warning because the server only checks the session on my next request, then sends me to the login page.