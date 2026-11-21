LA14

F1
Authentication and authorisation are not the same. In one sentence each: what did this lesson give you, and what is still missing next meeting?

This lesson gave my movie list authentication, so the app now knows who is signed in through register, login and logout. What is still missing is authorisation, because any signed-in user can still add, edit or delete every movie, and roles come next meeting.

F2
Why does a successful login call session()->regenerate()? What goes wrong if you skip it?

Logging in calls session()->regenerate() to give me a brand-new session id. If I skip it, someone who already knew my old session id could use it to act as me after I log in. This attack is called session fixation.

F3
Why does a failed login use the same message for a wrong password and an unknown email?

My login shows the same message, "The provided credentials do not match our records," for a wrong password and for an unknown email. If the messages were different, a stranger could find out which emails are registered in my movie list. The message tells the user enough without helping a stranger.

F4
Why do index and show stay public while create/edit/update/destroy use auth?

Index and show only let people view the movie list and a movie's details, which changes nothing, so guests can still browse. Create, store, edit, update and destroy change my movie records, so only those five routes need auth.

F5
You hid Add (and actions) for guests. Why is that not enough to secure those actions? What actually stops a stranger?

Hiding the Add, Edit and Delete buttons only makes the page look cleaner, because a guest can still type /movies/create in the address bar. What actually stops a stranger is the auth middleware on those five routes, which sends them to the login page instead.

F6
In screenshot 20 the route name was wrong. Why does auth middleware care that the route is named exactly login?

When the auth middleware stops a guest, Laravel redirects them to the route named exactly login. In screenshot 20 I renamed it to signin, so Laravel could not find it and showed "Route [login] not defined" instead of the login page.