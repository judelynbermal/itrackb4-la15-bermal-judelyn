
## Part F – Deciding Who May

### F1.**Your project answered one question last week and a second one this week. Name both questions, say which one your policy answers, and point at the file that answers the other.**

Last week my My Food Products project answered "who are you?" (authentication): register, login and logout through `RegisterController` and `LoginController`, plus the `auth` middleware on the `foods` routes in `routes/web.php`. This week it also answers "what may you do?" (authorisation), and `app/Policies/FoodPolicy.php` is the file that answers it: `create()`, `update()` and `delete()` return true only when `$user->role === 'admin'`, using the new `role` column on `users`.

### F2. **role is not in your User model's $fillable, and yet you set it and saved it in Tinker. Explain why both of those are true, and say what $fillable is actually guarding you against.**

`$fillable` only filters mass assignment, meaning arrays passed to `User::create([...])` or `->update([...])`. In Tinker I set the property directly (`$u->role = 'admin'; $u->save();`), which never goes through that filter. In my `User` model, `$fillable` is only `name`, `email` and `password`, so it protects me from a hand-added `role` input in the register form being silently written into the database. Even without `$fillable`, `RegisterController` only uses validated fields, and the column default of `user` covers the rest.

### F3. **A signed-in non-admin typing your create address gets a 403. A guest typing the same address gets your login page. Say which layer produced each response, and why the two are deliberately different.**

When a guest opens `/foods/create`, the `auth` middleware on the `foods` routes stops them first, and `redirectGuestsTo` in `bootstrap/app.php` sends them to the `login` route. A signed-in non-admin passes the middleware, then `Gate::authorize('create', Food::class)` in `FoodController@create` asks `FoodPolicy`, which says no, and Laravel returns 403. The two are different on purpose: a guest can fix the problem by logging in, while a signed-in non-admin is already known and logging in again would not help.

### F4. **Your list and detail pages are still open to everybody, and your policy says so. Explain why that is a decision and not something you forgot.**

`foods.index` and `foods.show` have no `auth` middleware and no `authorize` call, and `FoodPolicy::viewAny()` and `view()` return `true`. That is a decision: the food list is meant to be browsed by anyone, and only changing data needs an identity and a role. If I had left those two methods at their generated `false`, the policy would state a rule my project does not follow.

### F5. **The same rule is read by your controller and by your list page. What would go wrong if you had written that role check in both places by hand instead of in a policy?**

`@can('create', ...)`, `@can('update', $item)` and `@can('delete', $item)` in `foods/index.blade.php` and the `Gate::authorize` calls in `FoodController` all read the same `FoodPolicy`. If I had written `role === 'admin'` by hand in both the controller and the view, changing it (for example adding an `editor` role) would need edits in two or more places. If I forgot one, the page would show a button the controller refuses, or hide one the controller allows. The `@can` directives are only the display layer, while `authorize` is the actual security.

### F6. **What does SESSION_LIFETIME count, what does it not count, and why was there no warning before you found yourself logged out?**

`SESSION_LIFETIME` (in `.env`, read by `config/session.php`) counts minutes of inactivity since the last request, not minutes since I logged in. I set it to 1, waited just over a minute, clicked a link and landed on the login page. There was no warning because the server only checks the session when a request arrives, and an idle browser tab sends nothing, so the server has no way to tell me beforehand.
