# Users, organizations and teams

This reference follows the Gitea 28.4.0 REST specification and its [MIT notices](../licenses/GITEA-MIT.txt).

User credentials cover token, SSH and GPG key management and OAuth application registration. Use HTTP Basic authentication for operations that Gitea restricts to Basic auth. Membership and relationship checks return normally for HTTP 204 and retain Gitea’s 404 error.

Use unencoded names. Option and query arrays take the fields defined by Gitea. Pass paginated methods to ResultPager to iterate all pages.


## users()

| Method | HTTP route under /api/v1 | Gitea operation |
| --- | --- | --- |
| `current()` | `GET /user` | `userGetCurrent` |
| `search()` | `GET /users/search` | `userSearch` |
| `show()` | `GET /users/{username}` | `userGet` |
| `heatmap()` | `GET /users/{username}/heatmap` | `userGetHeatmapData` |
| `activity()` | `GET /users/{username}/activities/feeds` | `userListActivityFeeds` |
| `updateAvatar()` | `POST /user/avatar` | `userUpdateAvatar` |
| `deleteAvatar()` | `DELETE /user/avatar` | `userDeleteAvatar` |
| `emails()` | `GET /user/emails` | `userListEmails` |
| `addEmails()` | `POST /user/emails` | `userAddEmail` |
| `deleteEmails()` | `DELETE /user/emails` | `userDeleteEmail` |
| `settings()` | `GET /user/settings` | `getUserSettings` |
| `updateSettings()` | `PATCH /user/settings` | `updateUserSettings` |
| `repositories()` | `GET /users/{username}/repos` | `userListRepos` |
| `blocks()` | `GET /user/blocks` | `userListBlocks` |
| `checkBlock()` | `GET /user/blocks/{username}` | `userCheckUserBlock` |
| `block()` | `PUT /user/blocks/{username}` | `userBlockUser` |
| `unblock()` | `DELETE /user/blocks/{username}` | `userUnblockUser` |
| `stopwatches()` | `GET /user/stopwatches` | `userGetStopWatches` |

## userRelationships()

| Method | HTTP route under /api/v1 | Gitea operation |
| --- | --- | --- |
| `followers()` | `GET /user/followers` | `userCurrentListFollowers` |
| `following()` | `GET /user/following` | `userCurrentListFollowing` |
| `checkFollowing()` | `GET /user/following/{username}` | `userCurrentCheckFollowing` |
| `follow()` | `PUT /user/following/{username}` | `userCurrentPutFollow` |
| `unfollow()` | `DELETE /user/following/{username}` | `userCurrentDeleteFollow` |
| `followersOf()` | `GET /users/{username}/followers` | `userListFollowers` |
| `followingOf()` | `GET /users/{username}/following` | `userListFollowing` |
| `checkFollowingOf()` | `GET /users/{username}/following/{target}` | `userCheckFollowing` |
| `starred()` | `GET /user/starred` | `userCurrentListStarred` |
| `starredBy()` | `GET /users/{username}/starred` | `userListStarred` |
| `checkStar()` | `GET /user/starred/{owner}/{repo}` | `userCurrentCheckStarring` |
| `star()` | `PUT /user/starred/{owner}/{repo}` | `userCurrentPutStar` |
| `unstar()` | `DELETE /user/starred/{owner}/{repo}` | `userCurrentDeleteStar` |
| `stargazers()` | `GET /repos/{owner}/{repo}/stargazers` | `repoListStargazers` |
| `watched()` | `GET /user/subscriptions` | `userCurrentListSubscriptions` |
| `watchedBy()` | `GET /users/{username}/subscriptions` | `userListSubscriptions` |
| `watchers()` | `GET /repos/{owner}/{repo}/subscribers` | `repoListSubscribers` |
| `watchStatus()` | `GET /repos/{owner}/{repo}/subscription` | `userCurrentCheckSubscription` |
| `watch()` | `PUT /repos/{owner}/{repo}/subscription` | `userCurrentPutSubscription` |
| `unwatch()` | `DELETE /repos/{owner}/{repo}/subscription` | `userCurrentDeleteSubscription` |

## userCredentials()

| Method | HTTP route under /api/v1 | Gitea operation |
| --- | --- | --- |
| `currentToken()` | `GET /token` | `getCurrentToken` |
| `revokeCurrentToken()` | `DELETE /token` | `deleteCurrentToken` |
| `tokens()` | `GET /users/{username}/tokens` | `userGetTokens` |
| `createToken()` | `POST /users/{username}/tokens` | `userCreateToken` |
| `deleteToken()` | `DELETE /users/{username}/tokens/{token}` | `userDeleteAccessToken` |
| `oauthApplications()` | `GET /user/applications/oauth2` | `userGetOauth2Application` |
| `oauthApplication()` | `GET /user/applications/oauth2/{id}` | `userGetOAuth2Application` |
| `createOAuthApplication()` | `POST /user/applications/oauth2` | `userCreateOAuth2Application` |
| `updateOAuthApplication()` | `PATCH /user/applications/oauth2/{id}` | `userUpdateOAuth2Application` |
| `deleteOAuthApplication()` | `DELETE /user/applications/oauth2/{id}` | `userDeleteOAuth2Application` |
| `sshKeys()` | `GET /user/keys` | `userCurrentListKeys` |
| `sshKeysForUser()` | `GET /users/{username}/keys` | `userListKeys` |
| `sshKey()` | `GET /user/keys/{id}` | `userCurrentGetKey` |
| `addSshKey()` | `POST /user/keys` | `userCurrentPostKey` |
| `deleteSshKey()` | `DELETE /user/keys/{id}` | `userCurrentDeleteKey` |
| `gpgKeys()` | `GET /user/gpg_keys` | `userCurrentListGPGKeys` |
| `gpgKeysForUser()` | `GET /users/{username}/gpg_keys` | `userListGPGKeys` |
| `gpgKey()` | `GET /user/gpg_keys/{id}` | `userCurrentGetGPGKey` |
| `addGpgKey()` | `POST /user/gpg_keys` | `userCurrentPostGPGKey` |
| `deleteGpgKey()` | `DELETE /user/gpg_keys/{id}` | `userCurrentDeleteGPGKey` |
| `gpgVerificationToken()` | `GET /user/gpg_key_token` | `getVerificationToken` |
| `verifyGpgKey()` | `POST /user/gpg_key_verify` | `userVerifyGPGKey` |
| `hooks()` | `GET /user/hooks` | `userListHooks` |
| `hook()` | `GET /user/hooks/{id}` | `userGetHook` |
| `createHook()` | `POST /user/hooks` | `userCreateHook` |
| `updateHook()` | `PATCH /user/hooks/{id}` | `userEditHook` |
| `deleteHook()` | `DELETE /user/hooks/{id}` | `userDeleteHook` |

## organizations()

| Method | HTTP route under /api/v1 | Gitea operation |
| --- | --- | --- |
| `all()` | `GET /orgs` | `orgGetAll` |
| `show()` | `GET /orgs/{org}` | `orgGet` |
| `create()` | `POST /orgs` | `orgCreate` |
| `update()` | `PATCH /orgs/{org}` | `orgEdit` |
| `rename()` | `POST /orgs/{org}/rename` | `renameOrg` |
| `delete()` | `DELETE /orgs/{org}` | `orgDelete` |
| `forCurrentUser()` | `GET /user/orgs` | `orgListCurrentUserOrgs` |
| `forUser()` | `GET /users/{username}/orgs` | `orgListUserOrgs` |
| `userPermissions()` | `GET /users/{username}/orgs/{org}/permissions` | `orgGetUserPermissions` |
| `activity()` | `GET /orgs/{org}/activities/feeds` | `orgListActivityFeeds` |
| `updateAvatar()` | `POST /orgs/{org}/avatar` | `orgUpdateAvatar` |
| `deleteAvatar()` | `DELETE /orgs/{org}/avatar` | `orgDeleteAvatar` |
| `members()` | `GET /orgs/{org}/members` | `orgListMembers` |
| `checkMember()` | `GET /orgs/{org}/members/{username}` | `orgIsMember` |
| `removeMember()` | `DELETE /orgs/{org}/members/{username}` | `orgDeleteMember` |
| `publicMembers()` | `GET /orgs/{org}/public_members` | `orgListPublicMembers` |
| `checkPublicMember()` | `GET /orgs/{org}/public_members/{username}` | `orgIsPublicMember` |
| `publicizeMember()` | `PUT /orgs/{org}/public_members/{username}` | `orgPublicizeMember` |
| `concealMember()` | `DELETE /orgs/{org}/public_members/{username}` | `orgConcealMember` |
| `blocks()` | `GET /orgs/{org}/blocks` | `organizationListBlocks` |
| `checkBlock()` | `GET /orgs/{org}/blocks/{username}` | `organizationCheckUserBlock` |
| `block()` | `PUT /orgs/{org}/blocks/{username}` | `organizationBlockUser` |
| `unblock()` | `DELETE /orgs/{org}/blocks/{username}` | `organizationUnblockUser` |
| `hooks()` | `GET /orgs/{org}/hooks` | `orgListHooks` |
| `hook()` | `GET /orgs/{org}/hooks/{id}` | `orgGetHook` |
| `createHook()` | `POST /orgs/{org}/hooks` | `orgCreateHook` |
| `updateHook()` | `PATCH /orgs/{org}/hooks/{id}` | `orgEditHook` |
| `deleteHook()` | `DELETE /orgs/{org}/hooks/{id}` | `orgDeleteHook` |
| `createRepositoryLegacy()` | `POST /org/{org}/repos` | `createOrgRepoDeprecated` |
| `deleteRepositories()` | `DELETE /orgs/{org}/repos` | `orgDeleteRepos` |

## teams()

| Method | HTTP route under /api/v1 | Gitea operation |
| --- | --- | --- |
| `forOrganization()` | `GET /orgs/{org}/teams` | `orgListTeams` |
| `search()` | `GET /orgs/{org}/teams/search` | `teamSearch` |
| `forCurrentUser()` | `GET /user/teams` | `userListTeams` |
| `show()` | `GET /teams/{id}` | `orgGetTeam` |
| `create()` | `POST /orgs/{org}/teams` | `orgCreateTeam` |
| `update()` | `PATCH /teams/{id}` | `orgEditTeam` |
| `delete()` | `DELETE /teams/{id}` | `orgDeleteTeam` |
| `activity()` | `GET /teams/{id}/activities/feeds` | `orgListTeamActivityFeeds` |
| `members()` | `GET /teams/{id}/members` | `orgListTeamMembers` |
| `member()` | `GET /teams/{id}/members/{username}` | `orgListTeamMember` |
| `addMember()` | `PUT /teams/{id}/members/{username}` | `orgAddTeamMember` |
| `removeMember()` | `DELETE /teams/{id}/members/{username}` | `orgRemoveTeamMember` |
| `repositories()` | `GET /teams/{id}/repos` | `orgListTeamRepos` |
| `repository()` | `GET /teams/{id}/repos/{org}/{repo}` | `orgListTeamRepo` |
| `addRepository()` | `PUT /teams/{id}/repos/{org}/{repo}` | `orgAddTeamRepository` |
| `removeRepository()` | `DELETE /teams/{id}/repos/{org}/{repo}` | `orgRemoveTeamRepository` |
