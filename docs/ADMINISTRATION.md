# Administration and server information

This reference follows the Gitea 28.4.0 REST specification and its [MIT notices](../licenses/GITEA-MIT.txt).

Administration routes require the corresponding Gitea permissions. Markdown and markup methods return the rendered HTML. Signing keys return PSR-7 streams.

Use unencoded names. Option and query arrays take the fields defined by Gitea. Pass paginated methods to ResultPager to iterate all pages.


## admin()

| Method | HTTP route under /api/v1 | Gitea operation |
| --- | --- | --- |
| `cronTasks()` | `GET /admin/cron` | `adminCronList` |
| `runCronTask()` | `POST /admin/cron/{task}` | `adminCronRun` |
| `emails()` | `GET /admin/emails` | `adminGetAllEmails` |
| `searchEmails()` | `GET /admin/emails/search` | `adminSearchEmails` |
| `hooks()` | `GET /admin/hooks` | `adminListHooks` |
| `hook()` | `GET /admin/hooks/{id}` | `adminGetHook` |
| `createHook()` | `POST /admin/hooks` | `adminCreateHook` |
| `updateHook()` | `PATCH /admin/hooks/{id}` | `adminEditHook` |
| `deleteHook()` | `DELETE /admin/hooks/{id}` | `adminDeleteHook` |
| `organizations()` | `GET /admin/orgs` | `adminGetAllOrgs` |
| `unadoptedRepositories()` | `GET /admin/unadopted` | `adminUnadoptedList` |
| `adoptRepository()` | `POST /admin/unadopted/{owner}/{repo}` | `adminAdoptRepository` |
| `deleteUnadoptedRepository()` | `DELETE /admin/unadopted/{owner}/{repo}` | `adminDeleteUnadoptedRepository` |
| `users()` | `GET /admin/users` | `adminSearchUsers` |
| `createUser()` | `POST /admin/users` | `adminCreateUser` |
| `updateUser()` | `PATCH /admin/users/{username}` | `adminEditUser` |
| `renameUser()` | `POST /admin/users/{username}/rename` | `adminRenameUser` |
| `deleteUser()` | `DELETE /admin/users/{username}` | `adminDeleteUser` |
| `userBadges()` | `GET /admin/users/{username}/badges` | `adminListUserBadges` |
| `addUserBadges()` | `POST /admin/users/{username}/badges` | `adminAddUserBadges` |
| `deleteUserBadges()` | `DELETE /admin/users/{username}/badges` | `adminDeleteUserBadges` |
| `addUserSshKey()` | `POST /admin/users/{username}/keys` | `adminCreatePublicKey` |
| `deleteUserSshKey()` | `DELETE /admin/users/{username}/keys/{id}` | `adminDeleteUserPublicKey` |
| `createOrganizationForUser()` | `POST /admin/users/{username}/orgs` | `adminCreateOrg` |
| `createRepositoryForUser()` | `POST /admin/users/{username}/repos` | `adminCreateRepo` |

## settings()

| Method | HTTP route under /api/v1 | Gitea operation |
| --- | --- | --- |
| `api()` | `GET /settings/api` | `getGeneralAPISettings` |
| `attachments()` | `GET /settings/attachment` | `getGeneralAttachmentSettings` |
| `repositories()` | `GET /settings/repository` | `getGeneralRepositorySettings` |
| `ui()` | `GET /settings/ui` | `getGeneralUISettings` |

## miscellaneous()

| Method | HTTP route under /api/v1 | Gitea operation |
| --- | --- | --- |
| `version()` | `GET /version` | `getVersion` |
| `gitignoreTemplates()` | `GET /gitignore/templates` | `listGitignoresTemplates` |
| `gitignoreTemplate()` | `GET /gitignore/templates/{name}` | `getGitignoreTemplateInfo` |
| `labelTemplates()` | `GET /label/templates` | `listLabelTemplates` |
| `labelTemplate()` | `GET /label/templates/{name}` | `getLabelTemplateInfo` |
| `licenseTemplates()` | `GET /licenses` | `listLicenseTemplates` |
| `licenseTemplate()` | `GET /licenses/{name}` | `getLicenseTemplateInfo` |
| `markdown()` | `POST /markdown` | `renderMarkdown` |
| `rawMarkdown()` | `POST /markdown/raw` | `renderMarkdownRaw` |
| `markup()` | `POST /markup` | `renderMarkup` |
| `signingGpgKey()` | `GET /signing-key.gpg` | `getSigningKey` |
| `signingSshKey()` | `GET /signing-key.pub` | `getSigningKeySSH` |
