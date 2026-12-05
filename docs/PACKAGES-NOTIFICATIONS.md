# Packages and notifications

This reference follows the Gitea 28.4.0 REST specification and its [MIT notices](../licenses/GITEA-MIT.txt).

Package file methods return the metadata exposed by the REST API. Registry protocol endpoints have separate paths and are outside this specification. Notification marking returns the server payload or null when the response is empty.

Use unencoded names. Option and query arrays take the fields defined by Gitea. Pass paginated methods to ResultPager to iterate all pages.


## packages()

| Method | HTTP route under /api/v1 | Gitea operation |
| --- | --- | --- |
| `all()` | `GET /packages/{owner}` | `listPackages` |
| `versions()` | `GET /packages/{owner}/{type}/{name}` | `listPackageVersions` |
| `latest()` | `GET /packages/{owner}/{type}/{name}/-/latest` | `getLatestPackageVersion` |
| `show()` | `GET /packages/{owner}/{type}/{name}/{version}` | `getPackage` |
| `files()` | `GET /packages/{owner}/{type}/{name}/{version}/files` | `listPackageFiles` |
| `delete()` | `DELETE /packages/{owner}/{type}/{name}` | `deletePackage` |
| `deleteVersion()` | `DELETE /packages/{owner}/{type}/{name}/{version}` | `deletePackageVersion` |
| `link()` | `POST /packages/{owner}/{type}/{name}/-/link/{repo_name}` | `linkPackage` |
| `unlink()` | `POST /packages/{owner}/{type}/{name}/-/unlink` | `unlinkPackage` |
| `adminPackages()` | `GET /admin/packages` | `adminListPackages` |

## notifications()

| Method | HTTP route under /api/v1 | Gitea operation |
| --- | --- | --- |
| `all()` | `GET /notifications` | `notifyGetList` |
| `forRepository()` | `GET /repos/{owner}/{repo}/notifications` | `notifyGetRepoList` |
| `unreadCount()` | `GET /notifications/new` | `notifyNewAvailable` |
| `thread()` | `GET /notifications/threads/{id}` | `notifyGetThread` |
| `mark()` | `PUT /notifications` | `notifyReadList` |
| `markForRepository()` | `PUT /repos/{owner}/{repo}/notifications` | `notifyReadRepoList` |
| `markThread()` | `PATCH /notifications/threads/{id}` | `notifyReadThread` |
