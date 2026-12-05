# Collaboration resources

These resources use the Gitea 28.4.0 API. See the [API specification](https://github.com/go-gitea/gitea/blob/v28.4.0/templates/swagger/v1-swagger.generated.json) and its [MIT notices](../licenses/GITEA-MIT.txt).

Pass unencoded names. Issue and pull request numbers are repository-local. Project card operations take the issue ID returned by Gitea. Query parameters and option arrays use Gitea field names.

Use ResultPager for supported list operations. Wiki revisions use the server page size. Attachment uploads take a readable PSR-7 stream. Pull request diffs and patches return a stream.

An empty comment response returns null. Merge conflicts remain HTTP errors with status 409. isMerged checks the pull request itself after a 404 from the merge-status endpoint.

The Projects resource starts in the authenticated user scope. Call forRepository(owner, repo) or forOrganization(org) to select a scope. The forUser(username) method lists projects visible for a user.


## issueAttachments()

| Method | HTTP route under /api/v1 | Gitea operation |
| --- | --- | --- |
| `delete()` | `DELETE /repos/{owner}/{repo}/issues/{index}/assets/{attachment_id}` | `issueDeleteIssueAttachment` |
| `deleteForComment()` | `DELETE /repos/{owner}/{repo}/issues/comments/{id}/assets/{attachment_id}` | `issueDeleteIssueCommentAttachment` |
| `forComment()` | `GET /repos/{owner}/{repo}/issues/comments/{id}/assets` | `issueListIssueCommentAttachments` |
| `forIssue()` | `GET /repos/{owner}/{repo}/issues/{index}/assets` | `issueListIssueAttachments` |
| `show()` | `GET /repos/{owner}/{repo}/issues/{index}/assets/{attachment_id}` | `issueGetIssueAttachment` |
| `showForComment()` | `GET /repos/{owner}/{repo}/issues/comments/{id}/assets/{attachment_id}` | `issueGetIssueCommentAttachment` |
| `update()` | `PATCH /repos/{owner}/{repo}/issues/{index}/assets/{attachment_id}` | `issueEditIssueAttachment` |
| `updateForComment()` | `PATCH /repos/{owner}/{repo}/issues/comments/{id}/assets/{attachment_id}` | `issueEditIssueCommentAttachment` |
| `upload()` | `POST /repos/{owner}/{repo}/issues/{index}/assets` | `issueCreateIssueAttachment` |
| `uploadForComment()` | `POST /repos/{owner}/{repo}/issues/comments/{id}/assets` | `issueCreateIssueCommentAttachment` |

## issueComments()

| Method | HTTP route under /api/v1 | Gitea operation |
| --- | --- | --- |
| `addReaction()` | `POST /repos/{owner}/{repo}/issues/comments/{id}/reactions` | `issuePostCommentReaction` |
| `create()` | `POST /repos/{owner}/{repo}/issues/{index}/comments` | `issueCreateComment` |
| `delete()` | `DELETE /repos/{owner}/{repo}/issues/comments/{id}` | `issueDeleteComment` |
| `deleteByIssue()` | `DELETE /repos/{owner}/{repo}/issues/{index}/comments/{id}` | `issueDeleteCommentDeprecated` |
| `forIssue()` | `GET /repos/{owner}/{repo}/issues/{index}/comments` | `issueGetComments` |
| `forRepository()` | `GET /repos/{owner}/{repo}/issues/comments` | `issueGetRepoComments` |
| `reactions()` | `GET /repos/{owner}/{repo}/issues/comments/{id}/reactions` | `issueGetCommentReactions` |
| `removeReaction()` | `DELETE /repos/{owner}/{repo}/issues/comments/{id}/reactions` | `issueDeleteCommentReaction` |
| `show()` | `GET /repos/{owner}/{repo}/issues/comments/{id}` | `issueGetComment` |
| `timeline()` | `GET /repos/{owner}/{repo}/issues/{index}/timeline` | `issueGetCommentsAndTimeline` |
| `update()` | `PATCH /repos/{owner}/{repo}/issues/comments/{id}` | `issueEditComment` |
| `updateByIssue()` | `PATCH /repos/{owner}/{repo}/issues/{index}/comments/{id}` | `issueEditCommentDeprecated` |

## issues()

| Method | HTTP route under /api/v1 | Gitea operation |
| --- | --- | --- |
| `addAssignees()` | `POST /repos/{owner}/{repo}/issues/{index}/assignees` | `issueAddAssignees` |
| `addBlock()` | `POST /repos/{owner}/{repo}/issues/{index}/blocks` | `issueCreateIssueBlocking` |
| `addDependency()` | `POST /repos/{owner}/{repo}/issues/{index}/dependencies` | `issueCreateIssueDependencies` |
| `addLabels()` | `POST /repos/{owner}/{repo}/issues/{index}/labels` | `issueAddLabel` |
| `addReaction()` | `POST /repos/{owner}/{repo}/issues/{index}/reactions` | `issuePostIssueReaction` |
| `addTime()` | `POST /repos/{owner}/{repo}/issues/{index}/times` | `issueAddTime` |
| `all()` | `GET /repos/{owner}/{repo}/issues` | `issueListIssues` |
| `availableAssignees()` | `GET /repos/{owner}/{repo}/assignees` | `repoGetAssignees` |
| `blocks()` | `GET /repos/{owner}/{repo}/issues/{index}/blocks` | `issueListBlocks` |
| `checkAssignee()` | `GET /repos/{owner}/{repo}/issues/{index}/assignees/{assignee}` | `issueCheckAssignee` |
| `checkAvailableAssignee()` | `GET /repos/{owner}/{repo}/assignees/{assignee}` | `repoCheckAssignee` |
| `clearLabels()` | `DELETE /repos/{owner}/{repo}/issues/{index}/labels` | `issueClearLabels` |
| `configuration()` | `GET /repos/{owner}/{repo}/issue_config` | `repoGetIssueConfig` |
| `create()` | `POST /repos/{owner}/{repo}/issues` | `issueCreateIssue` |
| `currentUserTrackedTimes()` | `GET /user/times` | `userCurrentTrackedTimes` |
| `delete()` | `DELETE /repos/{owner}/{repo}/issues/{index}` | `issueDelete` |
| `deleteStopwatch()` | `DELETE /repos/{owner}/{repo}/issues/{index}/stopwatch/delete` | `issueDeleteStopWatch` |
| `deleteTime()` | `DELETE /repos/{owner}/{repo}/issues/{index}/times/{id}` | `issueDeleteTime` |
| `dependencies()` | `GET /repos/{owner}/{repo}/issues/{index}/dependencies` | `issueListIssueDependencies` |
| `labels()` | `GET /repos/{owner}/{repo}/issues/{index}/labels` | `issueGetLabels` |
| `lock()` | `PUT /repos/{owner}/{repo}/issues/{index}/lock` | `issueLockIssue` |
| `movePin()` | `PATCH /repos/{owner}/{repo}/issues/{index}/pin/{position}` | `moveIssuePin` |
| `pin()` | `POST /repos/{owner}/{repo}/issues/{index}/pin` | `pinIssue` |
| `pinAllowance()` | `GET /repos/{owner}/{repo}/new_pin_allowed` | `repoNewPinAllowed` |
| `pinned()` | `GET /repos/{owner}/{repo}/issues/pinned` | `repoListPinnedIssues` |
| `reactions()` | `GET /repos/{owner}/{repo}/issues/{index}/reactions` | `issueGetIssueReactions` |
| `removeAssignees()` | `DELETE /repos/{owner}/{repo}/issues/{index}/assignees` | `issueRemoveAssignees` |
| `removeBlock()` | `DELETE /repos/{owner}/{repo}/issues/{index}/blocks` | `issueRemoveIssueBlocking` |
| `removeDependency()` | `DELETE /repos/{owner}/{repo}/issues/{index}/dependencies` | `issueRemoveIssueDependencies` |
| `removeLabel()` | `DELETE /repos/{owner}/{repo}/issues/{index}/labels/{id}` | `issueRemoveLabel` |
| `removeReaction()` | `DELETE /repos/{owner}/{repo}/issues/{index}/reactions` | `issueDeleteIssueReaction` |
| `replaceLabels()` | `PUT /repos/{owner}/{repo}/issues/{index}/labels` | `issueReplaceLabels` |
| `repositoryTrackedTimes()` | `GET /repos/{owner}/{repo}/times` | `repoTrackedTimes` |
| `repositoryUserTrackedTimes()` | `GET /repos/{owner}/{repo}/times/{user}` | `userTrackedTimes` |
| `resetTime()` | `DELETE /repos/{owner}/{repo}/issues/{index}/times` | `issueResetTime` |
| `search()` | `GET /repos/issues/search` | `issueSearchIssues` |
| `show()` | `GET /repos/{owner}/{repo}/issues/{index}` | `issueGetIssue` |
| `startStopwatch()` | `POST /repos/{owner}/{repo}/issues/{index}/stopwatch/start` | `issueStartStopWatch` |
| `stopStopwatch()` | `POST /repos/{owner}/{repo}/issues/{index}/stopwatch/stop` | `issueStopStopWatch` |
| `subscribe()` | `PUT /repos/{owner}/{repo}/issues/{index}/subscriptions/{user}` | `issueAddSubscription` |
| `subscribers()` | `GET /repos/{owner}/{repo}/issues/{index}/subscriptions` | `issueSubscriptions` |
| `subscription()` | `GET /repos/{owner}/{repo}/issues/{index}/subscriptions/check` | `issueCheckSubscription` |
| `templates()` | `GET /repos/{owner}/{repo}/issue_templates` | `repoGetIssueTemplates` |
| `trackedTimes()` | `GET /repos/{owner}/{repo}/issues/{index}/times` | `issueTrackedTimes` |
| `unlock()` | `DELETE /repos/{owner}/{repo}/issues/{index}/lock` | `issueUnlockIssue` |
| `unpin()` | `DELETE /repos/{owner}/{repo}/issues/{index}/pin` | `unpinIssue` |
| `unsubscribe()` | `DELETE /repos/{owner}/{repo}/issues/{index}/subscriptions/{user}` | `issueDeleteSubscription` |
| `update()` | `PATCH /repos/{owner}/{repo}/issues/{index}` | `issueEditIssue` |
| `updateDeadline()` | `POST /repos/{owner}/{repo}/issues/{index}/deadline` | `issueEditIssueDeadline` |
| `validateConfiguration()` | `GET /repos/{owner}/{repo}/issue_config/validate` | `repoValidateIssueConfig` |

## labelsAndMilestones()

| Method | HTTP route under /api/v1 | Gitea operation |
| --- | --- | --- |
| `createLabel()` | `POST /repos/{owner}/{repo}/labels` | `issueCreateLabel` |
| `createMilestone()` | `POST /repos/{owner}/{repo}/milestones` | `issueCreateMilestone` |
| `createOrganizationLabel()` | `POST /orgs/{org}/labels` | `orgCreateLabel` |
| `deleteLabel()` | `DELETE /repos/{owner}/{repo}/labels/{id}` | `issueDeleteLabel` |
| `deleteMilestone()` | `DELETE /repos/{owner}/{repo}/milestones/{id}` | `issueDeleteMilestone` |
| `deleteOrganizationLabel()` | `DELETE /orgs/{org}/labels/{id}` | `orgDeleteLabel` |
| `label()` | `GET /repos/{owner}/{repo}/labels/{id}` | `issueGetLabel` |
| `labels()` | `GET /repos/{owner}/{repo}/labels` | `issueListLabels` |
| `milestone()` | `GET /repos/{owner}/{repo}/milestones/{id}` | `issueGetMilestone` |
| `milestones()` | `GET /repos/{owner}/{repo}/milestones` | `issueGetMilestonesList` |
| `organizationLabel()` | `GET /orgs/{org}/labels/{id}` | `orgGetLabel` |
| `organizationLabels()` | `GET /orgs/{org}/labels` | `orgListLabels` |
| `updateLabel()` | `PATCH /repos/{owner}/{repo}/labels/{id}` | `issueEditLabel` |
| `updateMilestone()` | `PATCH /repos/{owner}/{repo}/milestones/{id}` | `issueEditMilestone` |
| `updateOrganizationLabel()` | `PATCH /orgs/{org}/labels/{id}` | `orgEditLabel` |

## projects()

| Method | HTTP route under /api/v1 | Gitea operation |
| --- | --- | --- |
| `addIssue()` | `POST /user/projects/{id}/columns/{column_id}/issues/{issue_id}` | `userCurrentAddIssueToProjectColumn` |
| `all()` | `GET /user/projects` | `userCurrentListProjects` |
| `column()` | `GET /user/projects/{id}/columns/{column_id}` | `userCurrentGetProjectColumn` |
| `columnIssues()` | `GET /user/projects/{id}/columns/{column_id}/issues` | `userCurrentListProjectColumnIssues` |
| `columns()` | `GET /user/projects/{id}/columns` | `userCurrentListProjectColumns` |
| `create()` | `POST /user/projects` | `userCurrentCreateProject` |
| `createColumn()` | `POST /user/projects/{id}/columns` | `userCurrentCreateProjectColumn` |
| `delete()` | `DELETE /user/projects/{id}` | `userCurrentDeleteProject` |
| `deleteColumn()` | `DELETE /user/projects/{id}/columns/{column_id}` | `userCurrentDeleteProjectColumn` |
| `forUser()` | `GET /users/{username}/projects` | `userListProjects` |
| `moveIssue()` | `POST /user/projects/{id}/issues/{issue_id}/move` | `userCurrentMoveProjectIssue` |
| `removeIssue()` | `DELETE /user/projects/{id}/columns/{column_id}/issues/{issue_id}` | `userCurrentRemoveIssueFromProjectColumn` |
| `reorderColumns()` | `POST /user/projects/{id}/columns/move` | `userCurrentMoveProjectColumns` |
| `setDefaultColumn()` | `POST /user/projects/{id}/columns/{column_id}/default` | `userCurrentSetDefaultProjectColumn` |
| `show()` | `GET /user/projects/{id}` | `userCurrentGetProject` |
| `update()` | `PATCH /user/projects/{id}` | `userCurrentEditProject` |
| `updateColumn()` | `PATCH /user/projects/{id}/columns/{column_id}` | `userCurrentEditProjectColumn` |

## projects()->forOrganization(org)

| Method | HTTP route under /api/v1 | Gitea operation |
| --- | --- | --- |
| `addIssue()` | `POST /orgs/{org}/projects/{id}/columns/{column_id}/issues/{issue_id}` | `orgAddIssueToProjectColumn` |
| `all()` | `GET /orgs/{org}/projects` | `orgListProjects` |
| `column()` | `GET /orgs/{org}/projects/{id}/columns/{column_id}` | `orgGetProjectColumn` |
| `columnIssues()` | `GET /orgs/{org}/projects/{id}/columns/{column_id}/issues` | `orgListProjectColumnIssues` |
| `columns()` | `GET /orgs/{org}/projects/{id}/columns` | `orgListProjectColumns` |
| `create()` | `POST /orgs/{org}/projects` | `orgCreateProject` |
| `createColumn()` | `POST /orgs/{org}/projects/{id}/columns` | `orgCreateProjectColumn` |
| `delete()` | `DELETE /orgs/{org}/projects/{id}` | `orgDeleteProject` |
| `deleteColumn()` | `DELETE /orgs/{org}/projects/{id}/columns/{column_id}` | `orgDeleteProjectColumn` |
| `moveIssue()` | `POST /orgs/{org}/projects/{id}/issues/{issue_id}/move` | `orgMoveProjectIssue` |
| `removeIssue()` | `DELETE /orgs/{org}/projects/{id}/columns/{column_id}/issues/{issue_id}` | `orgRemoveIssueFromProjectColumn` |
| `reorderColumns()` | `POST /orgs/{org}/projects/{id}/columns/move` | `orgMoveProjectColumns` |
| `setDefaultColumn()` | `POST /orgs/{org}/projects/{id}/columns/{column_id}/default` | `orgSetDefaultProjectColumn` |
| `show()` | `GET /orgs/{org}/projects/{id}` | `orgGetProject` |
| `update()` | `PATCH /orgs/{org}/projects/{id}` | `orgEditProject` |
| `updateColumn()` | `PATCH /orgs/{org}/projects/{id}/columns/{column_id}` | `orgEditProjectColumn` |

## projects()->forRepository(owner, repo)

| Method | HTTP route under /api/v1 | Gitea operation |
| --- | --- | --- |
| `addIssue()` | `POST /repos/{owner}/{repo}/projects/{id}/columns/{column_id}/issues/{issue_id}` | `repoAddIssueToProjectColumn` |
| `all()` | `GET /repos/{owner}/{repo}/projects` | `repoListProjects` |
| `column()` | `GET /repos/{owner}/{repo}/projects/{id}/columns/{column_id}` | `repoGetProjectColumn` |
| `columnIssues()` | `GET /repos/{owner}/{repo}/projects/{id}/columns/{column_id}/issues` | `repoListProjectColumnIssues` |
| `columns()` | `GET /repos/{owner}/{repo}/projects/{id}/columns` | `repoListProjectColumns` |
| `create()` | `POST /repos/{owner}/{repo}/projects` | `repoCreateProject` |
| `createColumn()` | `POST /repos/{owner}/{repo}/projects/{id}/columns` | `repoCreateProjectColumn` |
| `delete()` | `DELETE /repos/{owner}/{repo}/projects/{id}` | `repoDeleteProject` |
| `deleteColumn()` | `DELETE /repos/{owner}/{repo}/projects/{id}/columns/{column_id}` | `repoDeleteProjectColumn` |
| `moveIssue()` | `POST /repos/{owner}/{repo}/projects/{id}/issues/{issue_id}/move` | `repoMoveProjectIssue` |
| `removeIssue()` | `DELETE /repos/{owner}/{repo}/projects/{id}/columns/{column_id}/issues/{issue_id}` | `repoRemoveIssueFromProjectColumn` |
| `reorderColumns()` | `POST /repos/{owner}/{repo}/projects/{id}/columns/move` | `repoMoveProjectColumns` |
| `setDefaultColumn()` | `POST /repos/{owner}/{repo}/projects/{id}/columns/{column_id}/default` | `repoSetDefaultProjectColumn` |
| `show()` | `GET /repos/{owner}/{repo}/projects/{id}` | `repoGetProject` |
| `update()` | `PATCH /repos/{owner}/{repo}/projects/{id}` | `repoEditProject` |
| `updateColumn()` | `PATCH /repos/{owner}/{repo}/projects/{id}/columns/{column_id}` | `repoEditProjectColumn` |

## pullRequests()

| Method | HTTP route under /api/v1 | Gitea operation |
| --- | --- | --- |
| `all()` | `GET /repos/{owner}/{repo}/pulls` | `repoListPullRequests` |
| `availableReviewers()` | `GET /repos/{owner}/{repo}/reviewers` | `repoGetReviewers` |
| `byBaseAndHead()` | `GET /repos/{owner}/{repo}/pulls/{base}/{head}` | `repoGetPullRequestByBaseHead` |
| `cancelScheduledMerge()` | `DELETE /repos/{owner}/{repo}/pulls/{index}/merge` | `repoCancelScheduledAutoMerge` |
| `commits()` | `GET /repos/{owner}/{repo}/pulls/{index}/commits` | `repoGetPullRequestCommits` |
| `create()` | `POST /repos/{owner}/{repo}/pulls` | `repoCreatePullRequest` |
| `createReview()` | `POST /repos/{owner}/{repo}/pulls/{index}/reviews` | `repoCreatePullReview` |
| `deleteReview()` | `DELETE /repos/{owner}/{repo}/pulls/{index}/reviews/{id}` | `repoDeletePullReview` |
| `diff()` | `GET /repos/{owner}/{repo}/pulls/{index}.{diffType}` | `repoDownloadPullDiffOrPatch` |
| `dismissReview()` | `POST /repos/{owner}/{repo}/pulls/{index}/reviews/{id}/dismissals` | `repoDismissPullReview` |
| `files()` | `GET /repos/{owner}/{repo}/pulls/{index}/files` | `repoGetPullRequestFiles` |
| `forCommit()` | `GET /repos/{owner}/{repo}/commits/{sha}/pull` | `repoGetCommitPullRequest` |
| `isMerged()` | `GET /repos/{owner}/{repo}/pulls/{index}/merge` | `repoPullRequestIsMerged` |
| `merge()` | `POST /repos/{owner}/{repo}/pulls/{index}/merge` | `repoMergePullRequest` |
| `pinned()` | `GET /repos/{owner}/{repo}/pulls/pinned` | `repoListPinnedPullRequests` |
| `removeRequestedReviewers()` | `DELETE /repos/{owner}/{repo}/pulls/{index}/requested_reviewers` | `repoDeletePullReviewRequests` |
| `replyToReviewComment()` | `POST /repos/{owner}/{repo}/pulls/{index}/comments/{id}/replies` | `repoCreatePullReviewCommentReply` |
| `requestReviewers()` | `POST /repos/{owner}/{repo}/pulls/{index}/requested_reviewers` | `repoCreatePullReviewRequests` |
| `resolveReviewComment()` | `POST /repos/{owner}/{repo}/pulls/comments/{id}/resolve` | `repoResolvePullReviewComment` |
| `restoreReview()` | `POST /repos/{owner}/{repo}/pulls/{index}/reviews/{id}/undismissals` | `repoUnDismissPullReview` |
| `review()` | `GET /repos/{owner}/{repo}/pulls/{index}/reviews/{id}` | `repoGetPullReview` |
| `reviewComments()` | `GET /repos/{owner}/{repo}/pulls/{index}/reviews/{id}/comments` | `repoGetPullReviewComments` |
| `reviews()` | `GET /repos/{owner}/{repo}/pulls/{index}/reviews` | `repoListPullReviews` |
| `show()` | `GET /repos/{owner}/{repo}/pulls/{index}` | `repoGetPullRequest` |
| `submitReview()` | `POST /repos/{owner}/{repo}/pulls/{index}/reviews/{id}` | `repoSubmitPullReview` |
| `unresolveReviewComment()` | `POST /repos/{owner}/{repo}/pulls/comments/{id}/unresolve` | `repoUnresolvePullReviewComment` |
| `update()` | `PATCH /repos/{owner}/{repo}/pulls/{index}` | `repoEditPullRequest` |
| `updateBranch()` | `POST /repos/{owner}/{repo}/pulls/{index}/update` | `repoUpdatePullRequest` |

## wiki()

| Method | HTTP route under /api/v1 | Gitea operation |
| --- | --- | --- |
| `create()` | `POST /repos/{owner}/{repo}/wiki/new` | `repoCreateWikiPage` |
| `delete()` | `DELETE /repos/{owner}/{repo}/wiki/page/{pageName}` | `repoDeleteWikiPage` |
| `pages()` | `GET /repos/{owner}/{repo}/wiki/pages` | `repoGetWikiPages` |
| `revisions()` | `GET /repos/{owner}/{repo}/wiki/revisions/{pageName}` | `repoGetWikiPageRevisions` |
| `show()` | `GET /repos/{owner}/{repo}/wiki/page/{pageName}` | `repoGetWikiPage` |
| `update()` | `PATCH /repos/{owner}/{repo}/wiki/page/{pageName}` | `repoEditWikiPage` |
