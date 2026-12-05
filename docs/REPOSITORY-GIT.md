# Repository and Git resources

These resources cover 119 operations from the
[Gitea 28.4.0 REST specification](https://github.com/go-gitea/gitea/blob/v28.4.0/templates/swagger/v1-swagger.generated.json).
See the specification's [MIT notices](../licenses/GITEA-MIT.txt).
The [workflow investigation methods](../README.md#workflow-investigation)
remain available alongside them.

Pass unencoded owner, repository, ref and file names. Methods with a
parameters array accept Gitea query names. Methods with an options array
accept Gitea's JSON field names. File writes use base64 content, and file
updates and deletions accept the SHA returned by a contents read.

JSON reads and writes return the server payload. Operations with no
response body return void and surface errors as exceptions. Archives,
raw files, Git LFS downloads, diffs and signing keys return PSR-7 streams.
Release attachment methods return metadata with Gitea's download URL.
Uploads accept a readable PSR-7 stream and use multipart form data.

The result pager accepts paginated top-level lists as well as Gitea
envelopes. Use page and limit for a direct page request, or page and
per_page for Git trees. A result pager takes its size in the constructor
and uses the correct parameter for the selected method.

These routes are pinned to Gitea 28.4.0. Availability on older servers
varies by endpoint. Authorization, server settings and repository features
control which operations can run.


## `$client->git()`

| Method | HTTP route under `/api/v1` | Gitea operation |
| --- | --- | --- |
| `archive()` | `GET /repos/{owner}/{repo}/archive/{archive}` | `repoGetArchive` |
| `branchProtections()` | `GET /repos/{owner}/{repo}/branch_protections` | `repoListBranchProtection` |
| `createBranchProtection()` | `POST /repos/{owner}/{repo}/branch_protections` | `repoCreateBranchProtection` |
| `reorderBranchProtections()` | `POST /repos/{owner}/{repo}/branch_protections/priority` | `repoUpdateBranchProtectionPriories` |
| `deleteBranchProtection()` | `DELETE /repos/{owner}/{repo}/branch_protections/{name}` | `repoDeleteBranchProtection` |
| `branchProtection()` | `GET /repos/{owner}/{repo}/branch_protections/{name}` | `repoGetBranchProtection` |
| `updateBranchProtection()` | `PATCH /repos/{owner}/{repo}/branch_protections/{name}` | `repoEditBranchProtection` |
| `branches()` | `GET /repos/{owner}/{repo}/branches` | `repoListBranches` |
| `createBranch()` | `POST /repos/{owner}/{repo}/branches` | `repoCreateBranch` |
| `deleteBranch()` | `DELETE /repos/{owner}/{repo}/branches/{branch}` | `repoDeleteBranch` |
| `branch()` | `GET /repos/{owner}/{repo}/branches/{branch}` | `repoGetBranch` |
| `renameBranch()` | `PATCH /repos/{owner}/{repo}/branches/{branch}` | `repoRenameBranch` |
| `updateBranch()` | `PUT /repos/{owner}/{repo}/branches/{branch}` | `repoUpdateBranch` |
| `commits()` | `GET /repos/{owner}/{repo}/commits` | `repoGetAllCommits` |
| `combinedStatus()` | `GET /repos/{owner}/{repo}/commits/{ref}/status` | `repoGetCombinedStatusByRef` |
| `statusesByRef()` | `GET /repos/{owner}/{repo}/commits/{ref}/statuses` | `repoListStatusesByRef` |
| `compare()` | `GET /repos/{owner}/{repo}/compare/{basehead}` | `repoCompareDiff` |
| `blob()` | `GET /repos/{owner}/{repo}/git/blobs/{sha}` | `GetBlob` |
| `commit()` | `GET /repos/{owner}/{repo}/git/commits/{sha}` | `repoGetSingleCommit` |
| `commitDiff()` | `GET /repos/{owner}/{repo}/git/commits/{sha}.{diffType}` | `repoDownloadCommitDiffOrPatch` |
| `note()` | `GET /repos/{owner}/{repo}/git/notes/{sha}` | `repoGetNote` |
| `refs()` | `GET /repos/{owner}/{repo}/git/refs` | `repoListAllGitRefs` |
| `refsMatching()` | `GET /repos/{owner}/{repo}/git/refs/{ref}` | `repoListGitRefs` |
| `annotatedTag()` | `GET /repos/{owner}/{repo}/git/tags/{sha}` | `GetAnnotatedTag` |
| `tree()` | `GET /repos/{owner}/{repo}/git/trees/{sha}` | `GetTree` |
| `statuses()` | `GET /repos/{owner}/{repo}/statuses/{sha}` | `repoListStatuses` |
| `createStatus()` | `POST /repos/{owner}/{repo}/statuses/{sha}` | `repoCreateStatus` |
| `tagProtections()` | `GET /repos/{owner}/{repo}/tag_protections` | `repoListTagProtection` |
| `createTagProtection()` | `POST /repos/{owner}/{repo}/tag_protections` | `repoCreateTagProtection` |
| `deleteTagProtection()` | `DELETE /repos/{owner}/{repo}/tag_protections/{id}` | `repoDeleteTagProtection` |
| `tagProtection()` | `GET /repos/{owner}/{repo}/tag_protections/{id}` | `repoGetTagProtection` |
| `updateTagProtection()` | `PATCH /repos/{owner}/{repo}/tag_protections/{id}` | `repoEditTagProtection` |
| `tags()` | `GET /repos/{owner}/{repo}/tags` | `repoListTags` |
| `createTag()` | `POST /repos/{owner}/{repo}/tags` | `repoCreateTag` |
| `deleteTag()` | `DELETE /repos/{owner}/{repo}/tags/{tag}` | `repoDeleteTag` |
| `tag()` | `GET /repos/{owner}/{repo}/tags/{tag}` | `repoGetTag` |

## `$client->releases()`

| Method | HTTP route under `/api/v1` | Gitea operation |
| --- | --- | --- |
| `all()` | `GET /repos/{owner}/{repo}/releases` | `repoListReleases` |
| `create()` | `POST /repos/{owner}/{repo}/releases` | `repoCreateRelease` |
| `latest()` | `GET /repos/{owner}/{repo}/releases/latest` | `repoGetLatestRelease` |
| `deleteByTag()` | `DELETE /repos/{owner}/{repo}/releases/tags/{tag}` | `repoDeleteReleaseByTag` |
| `byTag()` | `GET /repos/{owner}/{repo}/releases/tags/{tag}` | `repoGetReleaseByTag` |
| `delete()` | `DELETE /repos/{owner}/{repo}/releases/{id}` | `repoDeleteRelease` |
| `show()` | `GET /repos/{owner}/{repo}/releases/{id}` | `repoGetRelease` |
| `update()` | `PATCH /repos/{owner}/{repo}/releases/{id}` | `repoEditRelease` |
| `assets()` | `GET /repos/{owner}/{repo}/releases/{id}/assets` | `repoListReleaseAttachments` |
| `uploadAsset()` | `POST /repos/{owner}/{repo}/releases/{id}/assets` | `repoCreateReleaseAttachment` |
| `deleteAsset()` | `DELETE /repos/{owner}/{repo}/releases/{id}/assets/{attachment_id}` | `repoDeleteReleaseAttachment` |
| `asset()` | `GET /repos/{owner}/{repo}/releases/{id}/assets/{attachment_id}` | `repoGetReleaseAttachment` |
| `updateAsset()` | `PATCH /repos/{owner}/{repo}/releases/{id}/assets/{attachment_id}` | `repoEditReleaseAttachment` |

## `$client->repositories()`

| Method | HTTP route under `/api/v1` | Gitea operation |
| --- | --- | --- |
| `forOrganization()` | `GET /orgs/{org}/repos` | `orgListRepos` |
| `createForOrganization()` | `POST /orgs/{org}/repos` | `createOrgRepo` |
| `migrate()` | `POST /repos/migrate` | `repoMigrate` |
| `search()` | `GET /repos/search` | `repoSearch` |
| `delete()` | `DELETE /repos/{owner}/{repo}` | `repoDelete` |
| `update()` | `PATCH /repos/{owner}/{repo}` | `repoEdit` |
| `activity()` | `GET /repos/{owner}/{repo}/activities/feeds` | `repoListActivityFeeds` |
| `deleteAvatar()` | `DELETE /repos/{owner}/{repo}/avatar` | `repoDeleteAvatar` |
| `updateAvatar()` | `POST /repos/{owner}/{repo}/avatar` | `repoUpdateAvatar` |
| `forks()` | `GET /repos/{owner}/{repo}/forks` | `listForks` |
| `createFork()` | `POST /repos/{owner}/{repo}/forks` | `createFork` |
| `languages()` | `GET /repos/{owner}/{repo}/languages` | `repoGetLanguages` |
| `licenses()` | `GET /repos/{owner}/{repo}/licenses` | `repoGetLicenses` |
| `mergeUpstream()` | `POST /repos/{owner}/{repo}/merge-upstream` | `repoMergeUpstream` |
| `syncMirror()` | `POST /repos/{owner}/{repo}/mirror-sync` | `repoMirrorSync` |
| `pushMirrors()` | `GET /repos/{owner}/{repo}/push_mirrors` | `repoListPushMirrors` |
| `addPushMirror()` | `POST /repos/{owner}/{repo}/push_mirrors` | `repoAddPushMirror` |
| `syncPushMirrors()` | `POST /repos/{owner}/{repo}/push_mirrors-sync` | `repoPushMirrorSync` |
| `deletePushMirror()` | `DELETE /repos/{owner}/{repo}/push_mirrors/{name}` | `repoDeletePushMirror` |
| `pushMirror()` | `GET /repos/{owner}/{repo}/push_mirrors/{name}` | `repoGetPushMirrorByRemoteName` |
| `topics()` | `GET /repos/{owner}/{repo}/topics` | `repoListTopics` |
| `replaceTopics()` | `PUT /repos/{owner}/{repo}/topics` | `repoUpdateTopics` |
| `deleteTopic()` | `DELETE /repos/{owner}/{repo}/topics/{topic}` | `repoDeleteTopic` |
| `addTopic()` | `PUT /repos/{owner}/{repo}/topics/{topic}` | `repoAddTopic` |
| `transfer()` | `POST /repos/{owner}/{repo}/transfer` | `repoTransfer` |
| `acceptTransfer()` | `POST /repos/{owner}/{repo}/transfer/accept` | `acceptRepoTransfer` |
| `rejectTransfer()` | `POST /repos/{owner}/{repo}/transfer/reject` | `rejectRepoTransfer` |
| `fromTemplate()` | `POST /repos/{template_owner}/{template_repo}/generate` | `generateRepo` |
| `byId()` | `GET /repositories/{id}` | `repoGetByID` |
| `searchTopics()` | `GET /topics/search` | `topicSearch` |
| `forCurrentUser()` | `GET /user/repos` | `userCurrentListRepos` |
| `create()` | `POST /user/repos` | `createCurrentUserRepo` |

## `$client->repositoryAccess()`

| Method | HTTP route under `/api/v1` | Gitea operation |
| --- | --- | --- |
| `collaborators()` | `GET /repos/{owner}/{repo}/collaborators` | `repoListCollaborators` |
| `removeCollaborator()` | `DELETE /repos/{owner}/{repo}/collaborators/{collaborator}` | `repoDeleteCollaborator` |
| `checkCollaborator()` | `GET /repos/{owner}/{repo}/collaborators/{collaborator}` | `repoCheckCollaborator` |
| `addCollaborator()` | `PUT /repos/{owner}/{repo}/collaborators/{collaborator}` | `repoAddCollaborator` |
| `collaboratorPermission()` | `GET /repos/{owner}/{repo}/collaborators/{collaborator}/permission` | `repoGetRepoPermissions` |
| `hooks()` | `GET /repos/{owner}/{repo}/hooks` | `repoListHooks` |
| `createHook()` | `POST /repos/{owner}/{repo}/hooks` | `repoCreateHook` |
| `gitHooks()` | `GET /repos/{owner}/{repo}/hooks/git` | `repoListGitHooks` |
| `deleteGitHook()` | `DELETE /repos/{owner}/{repo}/hooks/git/{id}` | `repoDeleteGitHook` |
| `gitHook()` | `GET /repos/{owner}/{repo}/hooks/git/{id}` | `repoGetGitHook` |
| `updateGitHook()` | `PATCH /repos/{owner}/{repo}/hooks/git/{id}` | `repoEditGitHook` |
| `deleteHook()` | `DELETE /repos/{owner}/{repo}/hooks/{id}` | `repoDeleteHook` |
| `hook()` | `GET /repos/{owner}/{repo}/hooks/{id}` | `repoGetHook` |
| `updateHook()` | `PATCH /repos/{owner}/{repo}/hooks/{id}` | `repoEditHook` |
| `testHook()` | `POST /repos/{owner}/{repo}/hooks/{id}/tests` | `repoTestHook` |
| `deployKeys()` | `GET /repos/{owner}/{repo}/keys` | `repoListKeys` |
| `createDeployKey()` | `POST /repos/{owner}/{repo}/keys` | `repoCreateKey` |
| `createDeployToken()` | `POST /repos/{owner}/{repo}/keys/tokens` | `repoCreateDeployToken` |
| `deleteDeployKey()` | `DELETE /repos/{owner}/{repo}/keys/{id}` | `repoDeleteKey` |
| `deployKey()` | `GET /repos/{owner}/{repo}/keys/{id}` | `repoGetKey` |
| `signingGpgKey()` | `GET /repos/{owner}/{repo}/signing-key.gpg` | `repoSigningKey` |
| `signingSshKey()` | `GET /repos/{owner}/{repo}/signing-key.pub` | `repoSigningKeySSH` |
| `teams()` | `GET /repos/{owner}/{repo}/teams` | `repoListTeams` |
| `removeTeam()` | `DELETE /repos/{owner}/{repo}/teams/{team}` | `repoDeleteTeam` |
| `team()` | `GET /repos/{owner}/{repo}/teams/{team}` | `repoCheckTeam` |
| `addTeam()` | `PUT /repos/{owner}/{repo}/teams/{team}` | `repoAddTeam` |

## `$client->repositoryContents()`

| Method | HTTP route under `/api/v1` | Gitea operation |
| --- | --- | --- |
| `rootDirectory()` | `GET /repos/{owner}/{repo}/contents` | `repoGetContentsList` |
| `changeFiles()` | `POST /repos/{owner}/{repo}/contents` | `repoChangeFiles` |
| `extended()` | `GET /repos/{owner}/{repo}/contents-ext/{filepath}` | `repoGetContentsExt` |
| `deleteFile()` | `DELETE /repos/{owner}/{repo}/contents/{filepath}` | `repoDeleteFile` |
| `createFile()` | `POST /repos/{owner}/{repo}/contents/{filepath}` | `repoCreateFile` |
| `updateFile()` | `PUT /repos/{owner}/{repo}/contents/{filepath}` | `repoUpdateFile` |
| `applyPatch()` | `POST /repos/{owner}/{repo}/diffpatch` | `repoApplyDiffPatch` |
| `editorConfig()` | `GET /repos/{owner}/{repo}/editorconfig/{filepath}` | `repoGetEditorConfig` |
| `files()` | `GET /repos/{owner}/{repo}/file-contents` | `repoGetFileContents` |
| `filesViaPost()` | `POST /repos/{owner}/{repo}/file-contents` | `repoGetFileContentsPost` |
| `media()` | `GET /repos/{owner}/{repo}/media/{filepath}` | `repoGetRawFileOrLFS` |
| `raw()` | `GET /repos/{owner}/{repo}/raw/{filepath}` | `repoGetRawFile` |
