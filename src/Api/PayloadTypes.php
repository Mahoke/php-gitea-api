<?php

declare(strict_types=1);

namespace Gitea\Api;

/**
 * Open JSON objects from the pinned Gitea 28.4.0 REST specification.
 * See the package README and licenses/GITEA-MIT.txt for attribution.
 * The repository parent and GPG subkey shapes describe one embedded level of
 * the recursive wire types.
 *
 * @phpstan-type ApiAccessToken array{
 *     created_at?: string,
 *     id?: int,
 *     last_used_at?: string,
 *     name?: string,
 *     scopes?: list<string>,
 *     sha1?: string,
 *     token_last_eight?: string,
 *     ...<string, mixed>,
 * }
 * @phpstan-type ApiActionArtifact array{
 *     archive_download_url?: string,
 *     created_at?: string,
 *     expired?: bool,
 *     expires_at?: string,
 *     id?: int,
 *     name?: string,
 *     size_in_bytes?: int,
 *     updated_at?: string,
 *     url?: string,
 *     workflow_run?: ApiActionWorkflowRun,
 *     ...<string, mixed>,
 * }
 * @phpstan-type ApiActionArtifactsResponse array{artifacts?: list<ApiActionArtifact>, total_count?: int, ...<string, mixed>}
 * @phpstan-type ApiActionRunner array{
 *     busy?: bool,
 *     disabled?: bool,
 *     ephemeral?: bool,
 *     id?: int,
 *     labels?: list<ApiActionRunnerLabel>,
 *     name?: string,
 *     status?: string,
 *     ...<string, mixed>,
 * }
 * @phpstan-type ApiActionRunnerLabel array{id?: int, name?: string, type?: string, ...<string, mixed>}
 * @phpstan-type ApiActionRunnersResponse array{runners?: list<ApiActionRunner>, total_count?: int, ...<string, mixed>}
 * @phpstan-type ApiActionTask array{
 *     created_at?: string,
 *     display_title?: string,
 *     event?: string,
 *     head_branch?: string,
 *     head_sha?: string,
 *     id?: int,
 *     name?: string,
 *     run_number?: int,
 *     run_started_at?: string,
 *     status?: string,
 *     updated_at?: string,
 *     url?: string,
 *     workflow_id?: string,
 *     ...<string, mixed>,
 * }
 * @phpstan-type ApiActionTaskResponse array{total_count?: int, workflow_runs?: list<ApiActionTask>, ...<string, mixed>}
 * @phpstan-type ApiActionVariable array{data?: string, description?: string, name?: string, owner_id?: int, repo_id?: int, ...<string, mixed>}
 * @phpstan-type ApiActionWorkflow array{
 *     badge_url?: string,
 *     created_at?: string,
 *     deleted_at?: string|null,
 *     html_url?: string,
 *     id?: string,
 *     name?: string,
 *     path?: string,
 *     state?: string,
 *     updated_at?: string,
 *     url?: string,
 *     ...<string, mixed>,
 * }
 * @phpstan-type ApiActionWorkflowJob array{
 *     completed_at?: string|null,
 *     conclusion?: string|null,
 *     created_at?: string,
 *     head_branch?: string,
 *     head_sha?: string,
 *     html_url?: string,
 *     id?: int,
 *     labels?: list<string>,
 *     name?: string,
 *     run_attempt?: int,
 *     run_id?: int,
 *     run_url?: string,
 *     runner_id?: int,
 *     runner_name?: string,
 *     started_at?: string|null,
 *     status?: string,
 *     steps?: list<ApiActionWorkflowStep>,
 *     url?: string,
 *     ...<string, mixed>,
 * }
 * @phpstan-type ApiActionWorkflowRun array{
 *     actor?: ApiUser,
 *     artifacts_url?: string,
 *     cancel_url?: string,
 *     completed_at?: string|null,
 *     conclusion?: string|null,
 *     created_at?: string,
 *     display_title?: string,
 *     event?: string,
 *     head_branch?: string,
 *     head_repository?: ApiRepository,
 *     head_sha?: string,
 *     html_url?: string,
 *     id?: int,
 *     jobs_url?: string,
 *     logs_url?: string,
 *     path?: string,
 *     previous_attempt_url?: string|null,
 *     pull_requests?: list<ApiPullRequestMinimal>,
 *     repository?: ApiRepository,
 *     repository_id?: int,
 *     rerun_url?: string,
 *     run_attempt?: int,
 *     run_number?: int,
 *     started_at?: string|null,
 *     status?: string,
 *     trigger_actor?: ApiUser,
 *     updated_at?: string,
 *     url?: string,
 *     ...<string, mixed>,
 * }
 * @phpstan-type ApiActionWorkflowStep array{
 *     completed_at?: string,
 *     conclusion?: string,
 *     name?: string,
 *     number?: int,
 *     started_at?: string,
 *     status?: string,
 *     ...<string, mixed>,
 * }
 * @phpstan-type ApiActivity array{
 *     act_user?: ApiUser,
 *     act_user_id?: int,
 *     comment?: ApiComment,
 *     comment_id?: int,
 *     content?: string,
 *     created?: string,
 *     id?: int,
 *     is_private?: bool,
 *     op_type?: string,
 *     ref_name?: string,
 *     repo?: ApiRepository,
 *     repo_id?: int,
 *     user_id?: int,
 *     ...<string, mixed>,
 * }
 * @phpstan-type ApiAddCollaboratorOption array{permission?: string, ...<string, mixed>}
 * @phpstan-type ApiAddTimeOption array{created?: string, time: int, user_name?: string, ...<string, mixed>}
 * @phpstan-type ApiAnnotatedTag array{
 *     message?: string,
 *     object?: ApiAnnotatedTagObject,
 *     sha?: string,
 *     tag?: string,
 *     tagger?: ApiCommitUser,
 *     url?: string,
 *     verification?: ApiPayloadCommitVerification,
 *     ...<string, mixed>,
 * }
 * @phpstan-type ApiAnnotatedTagObject array{sha?: string, type?: string, url?: string, ...<string, mixed>}
 * @phpstan-type ApiApplyDiffPatchFileOptions array{
 *     author?: ApiIdentity,
 *     branch?: string,
 *     committer?: ApiIdentity,
 *     content: string,
 *     dates?: ApiCommitDateOptions,
 *     force_push?: bool,
 *     message?: string,
 *     new_branch?: string,
 *     signoff?: bool,
 *     ...<string, mixed>,
 * }
 * @phpstan-type ApiAttachment array{
 *     browser_download_url?: string,
 *     created_at?: string,
 *     download_count?: int,
 *     id?: int,
 *     name?: string,
 *     size?: int,
 *     uuid?: string,
 *     ...<string, mixed>,
 * }
 * @phpstan-type ApiBadge array{description?: string, id?: int, image_url?: string, slug?: string, Description?: string, ID?: int, ImageURL?: string, Slug?: string, ...<string, mixed>}
 * @phpstan-type ApiBranch array{
 *     commit?: ApiPayloadCommit,
 *     effective_branch_protection_name?: string,
 *     enable_status_check?: bool,
 *     name?: string,
 *     protected?: bool,
 *     required_approvals?: int,
 *     status_check_contexts?: list<string>,
 *     user_can_merge?: bool,
 *     user_can_push?: bool,
 *     ...<string, mixed>,
 * }
 * @phpstan-type ApiBranchProtection array{
 *     approvals_whitelist_teams?: list<string>,
 *     approvals_whitelist_username?: list<string>,
 *     block_admin_merge_override?: bool,
 *     block_on_codeowner_reviews?: bool,
 *     block_on_official_review_requests?: bool,
 *     block_on_outdated_branch?: bool,
 *     block_on_rejected_reviews?: bool,
 *     branch_name?: string,
 *     bypass_allowlist_teams?: list<string>,
 *     bypass_allowlist_usernames?: list<string>,
 *     created_at?: string,
 *     dismiss_stale_approvals?: bool,
 *     enable_approvals_whitelist?: bool,
 *     enable_bypass_allowlist?: bool,
 *     enable_force_push?: bool,
 *     enable_force_push_allowlist?: bool,
 *     enable_merge_whitelist?: bool,
 *     enable_push?: bool,
 *     enable_push_whitelist?: bool,
 *     enable_status_check?: bool,
 *     force_push_allowlist_deploy_keys?: bool,
 *     force_push_allowlist_teams?: list<string>,
 *     force_push_allowlist_usernames?: list<string>,
 *     ignore_stale_approvals?: bool,
 *     merge_whitelist_teams?: list<string>,
 *     merge_whitelist_usernames?: list<string>,
 *     priority?: int,
 *     protected_file_patterns?: string,
 *     push_whitelist_deploy_keys?: bool,
 *     push_whitelist_teams?: list<string>,
 *     push_whitelist_usernames?: list<string>,
 *     require_signed_commits?: bool,
 *     required_approvals?: int,
 *     rule_name?: string,
 *     status_check_contexts?: list<string>,
 *     unprotected_file_patterns?: string,
 *     updated_at?: string,
 *     ...<string, mixed>,
 * }
 * @phpstan-type ApiChangeFileOperation array{content?: string, from_path?: string, operation: string, path: string, sha?: string, ...<string, mixed>}
 * @phpstan-type ApiChangeFilesOptions array{
 *     author?: ApiIdentity,
 *     branch?: string,
 *     committer?: ApiIdentity,
 *     dates?: ApiCommitDateOptions,
 *     files: list<ApiChangeFileOperation>,
 *     force_push?: bool,
 *     message?: string,
 *     new_branch?: string,
 *     signoff?: bool,
 *     ...<string, mixed>,
 * }
 * @phpstan-type ApiChangedFile array{
 *     additions?: int,
 *     changes?: int,
 *     contents_url?: string,
 *     deletions?: int,
 *     filename?: string,
 *     html_url?: string,
 *     previous_filename?: string,
 *     raw_url?: string,
 *     status?: string,
 *     ...<string, mixed>,
 * }
 * @phpstan-type ApiCombinedStatus array{
 *     commit_url?: string,
 *     repository?: ApiRepository,
 *     sha?: string,
 *     state?: string,
 *     statuses?: list<ApiCommitStatus>,
 *     total_count?: int,
 *     url?: string,
 *     ...<string, mixed>,
 * }
 * @phpstan-type ApiComment array{
 *     assets?: list<ApiAttachment>,
 *     body?: string,
 *     created_at?: string,
 *     html_url?: string,
 *     id?: int,
 *     issue_url?: string,
 *     original_author?: string,
 *     original_author_id?: int,
 *     pull_request_url?: string,
 *     updated_at?: string,
 *     user?: ApiUser,
 *     ...<string, mixed>,
 * }
 * @phpstan-type ApiCommit array{
 *     author?: ApiUser,
 *     commit?: ApiRepoCommit,
 *     committer?: ApiUser,
 *     created?: string,
 *     files?: list<ApiCommitAffectedFiles>,
 *     html_url?: string,
 *     parents?: list<ApiCommitMeta>,
 *     sha?: string,
 *     stats?: ApiCommitStats,
 *     url?: string,
 *     ...<string, mixed>,
 * }
 * @phpstan-type ApiCommitAffectedFiles array{filename?: string, status?: string, ...<string, mixed>}
 * @phpstan-type ApiCommitDateOptions array{author?: string, committer?: string, ...<string, mixed>}
 * @phpstan-type ApiCommitMeta array{created?: string, sha?: string, url?: string, ...<string, mixed>}
 * @phpstan-type ApiCommitStats array{additions?: int, deletions?: int, total?: int, ...<string, mixed>}
 * @phpstan-type ApiCommitStatus array{
 *     context?: string,
 *     created_at?: string,
 *     creator?: ApiUser,
 *     description?: string,
 *     id?: int,
 *     status?: string,
 *     target_url?: string,
 *     updated_at?: string,
 *     url?: string,
 *     ...<string, mixed>,
 * }
 * @phpstan-type ApiCommitUser array{date?: string, email?: string, name?: string, ...<string, mixed>}
 * @phpstan-type ApiCompare array{commits?: list<ApiCommit>, total_commits?: int, ...<string, mixed>}
 * @phpstan-type ApiContentsExtResponse array{dir_contents?: list<ApiContentsResponse>, file_contents?: ApiContentsResponse, ...<string, mixed>}
 * @phpstan-type ApiContentsResponse array{
 *     _links?: ApiFileLinksResponse,
 *     content?: string|null,
 *     download_url?: string,
 *     encoding?: string|null,
 *     git_url?: string,
 *     html_url?: string,
 *     last_author_date?: string,
 *     last_commit_message?: string,
 *     last_commit_sha?: string,
 *     last_committer_date?: string,
 *     lfs_oid?: string,
 *     lfs_size?: int,
 *     mode?: string,
 *     name?: string,
 *     path?: string,
 *     sha?: string,
 *     size?: int,
 *     submodule_git_url?: string|null,
 *     target?: string|null,
 *     type?: string,
 *     url?: string,
 *     ...<string, mixed>,
 * }
 * @phpstan-type ApiCreateAccessTokenOption array{name: string, scopes?: list<string>, ...<string, mixed>}
 * @phpstan-type ApiCreateActionWorkflowDispatch array{inputs?: array<string, string>, ref: string, ...<string, mixed>}
 * @phpstan-type ApiCreateBranchProtectionOption array{
 *     approvals_whitelist_teams?: list<string>,
 *     approvals_whitelist_username?: list<string>,
 *     block_admin_merge_override?: bool,
 *     block_on_codeowner_reviews?: bool,
 *     block_on_official_review_requests?: bool,
 *     block_on_outdated_branch?: bool,
 *     block_on_rejected_reviews?: bool,
 *     branch_name?: string,
 *     bypass_allowlist_teams?: list<string>,
 *     bypass_allowlist_usernames?: list<string>,
 *     dismiss_stale_approvals?: bool,
 *     enable_approvals_whitelist?: bool,
 *     enable_bypass_allowlist?: bool,
 *     enable_force_push?: bool,
 *     enable_force_push_allowlist?: bool,
 *     enable_merge_whitelist?: bool,
 *     enable_push?: bool,
 *     enable_push_whitelist?: bool,
 *     enable_status_check?: bool,
 *     force_push_allowlist_deploy_keys?: bool,
 *     force_push_allowlist_teams?: list<string>,
 *     force_push_allowlist_usernames?: list<string>,
 *     ignore_stale_approvals?: bool,
 *     merge_whitelist_teams?: list<string>,
 *     merge_whitelist_usernames?: list<string>,
 *     priority?: int,
 *     protected_file_patterns?: string,
 *     push_whitelist_deploy_keys?: bool,
 *     push_whitelist_teams?: list<string>,
 *     push_whitelist_usernames?: list<string>,
 *     require_signed_commits?: bool,
 *     required_approvals?: int,
 *     rule_name?: string,
 *     status_check_contexts?: list<string>,
 *     unprotected_file_patterns?: string,
 *     ...<string, mixed>,
 * }
 * @phpstan-type ApiCreateBranchRepoOption array{new_branch_name: string, old_branch_name?: string, old_ref_name?: string, ...<string, mixed>}
 * @phpstan-type ApiCreateDeployKeyTokenOption array{read_only?: bool, title: string, ...<string, mixed>}
 * @phpstan-type ApiCreateEmailOption array{emails?: list<string>, ...<string, mixed>}
 * @phpstan-type ApiCreateFileOptions array{
 *     author?: ApiIdentity,
 *     branch?: string,
 *     committer?: ApiIdentity,
 *     content: string,
 *     dates?: ApiCommitDateOptions,
 *     force_push?: bool,
 *     message?: string,
 *     new_branch?: string,
 *     signoff?: bool,
 *     ...<string, mixed>,
 * }
 * @phpstan-type ApiCreateForkOption array{name?: string, organization?: string, ...<string, mixed>}
 * @phpstan-type ApiCreateGPGKeyOption array{armored_public_key: string, armored_signature?: string, ...<string, mixed>}
 * @phpstan-type ApiCreateHookOption array{
 *     active?: bool,
 *     authorization_header?: string,
 *     branch_filter?: string,
 *     config: array<string, string>,
 *     events?: list<string>,
 *     name?: string,
 *     type: string,
 *     ...<string, mixed>,
 * }
 * @phpstan-type ApiCreateIssueCommentOption array{body: string, ...<string, mixed>}
 * @phpstan-type ApiCreateIssueOption array{
 *     assignee?: string,
 *     assignees?: list<string>,
 *     body?: string,
 *     closed?: bool,
 *     due_date?: string,
 *     labels?: list<int>,
 *     milestone?: int,
 *     projects?: list<int>,
 *     ref?: string,
 *     title: string,
 *     ...<string, mixed>,
 * }
 * @phpstan-type ApiCreateKeyOption array{key: string, read_only?: bool, title: string, ...<string, mixed>}
 * @phpstan-type ApiCreateLabelOption array{color: string, description?: string, exclusive?: bool, is_archived?: bool, name: string, ...<string, mixed>}
 * @phpstan-type ApiCreateMilestoneOption array{description?: string, due_on?: string, state?: string, title?: string, ...<string, mixed>}
 * @phpstan-type ApiCreateOAuth2ApplicationOptions array{
 *     confidential_client?: bool,
 *     name?: string,
 *     redirect_uris?: list<string>,
 *     skip_secondary_authorization?: bool,
 *     ...<string, mixed>,
 * }
 * @phpstan-type ApiCreateOrUpdateSecretOption array{data: string, description?: string, ...<string, mixed>}
 * @phpstan-type ApiCreateOrgOption array{
 *     description?: string,
 *     email?: string,
 *     full_name?: string,
 *     location?: string,
 *     repo_admin_change_team_access?: bool,
 *     username: string,
 *     visibility?: string,
 *     website?: string,
 *     ...<string, mixed>,
 * }
 * @phpstan-type ApiCreateProjectColumnOption array{color?: string, title: string, ...<string, mixed>}
 * @phpstan-type ApiCreateProjectOption array{card_type?: string, description?: string, template_type?: string, title: string, ...<string, mixed>}
 * @phpstan-type ApiCreatePullRequestOption array{
 *     allow_maintainer_edit?: bool,
 *     assignee?: string,
 *     assignees?: list<string>,
 *     base?: string,
 *     body?: string,
 *     due_date?: string,
 *     head?: string,
 *     labels?: list<int>,
 *     milestone?: int,
 *     reviewers?: list<string>,
 *     team_reviewers?: list<string>,
 *     title?: string,
 *     ...<string, mixed>,
 * }
 * @phpstan-type ApiCreatePullReviewComment array{body?: string, new_position?: int, old_position?: int, path: string, ...<string, mixed>}
 * @phpstan-type ApiCreatePullReviewCommentReplyOptions array{body?: string, ...<string, mixed>}
 * @phpstan-type ApiCreatePullReviewOptions array{body?: string, comments?: list<ApiCreatePullReviewComment>, commit_id?: string, event?: string, ...<string, mixed>}
 * @phpstan-type ApiCreatePushMirrorOption array{
 *     interval?: string,
 *     remote_address?: string,
 *     remote_password?: string,
 *     remote_username?: string,
 *     sync_on_commit?: bool,
 *     ...<string, mixed>,
 * }
 * @phpstan-type ApiCreateReleaseOption array{
 *     body?: string,
 *     draft?: bool,
 *     name?: string,
 *     prerelease?: bool,
 *     tag_message?: string,
 *     tag_name: string,
 *     target_commitish?: string,
 *     ...<string, mixed>,
 * }
 * @phpstan-type ApiCreateRepoOption array{
 *     auto_init?: bool,
 *     default_branch?: string,
 *     description?: string,
 *     gitignores?: string,
 *     issue_labels?: string,
 *     license?: string,
 *     name: string,
 *     object_format_name?: string,
 *     private?: bool,
 *     readme?: string,
 *     template?: bool,
 *     trust_model?: string,
 *     ...<string, mixed>,
 * }
 * @phpstan-type ApiCreateStatusOption array{context?: string, description?: string, state?: string, target_url?: string, ...<string, mixed>}
 * @phpstan-type ApiCreateTagOption array{message?: string, tag_name: string, target?: string, ...<string, mixed>}
 * @phpstan-type ApiCreateTagProtectionOption array{name_pattern?: string, whitelist_teams?: list<string>, whitelist_usernames?: list<string>, ...<string, mixed>}
 * @phpstan-type ApiCreateTeamOption array{
 *     can_create_org_repo?: bool,
 *     description?: string,
 *     includes_all_repositories?: bool,
 *     name: string,
 *     permission?: string,
 *     units?: list<string>,
 *     units_map?: array<string, string>,
 *     visibility?: string,
 *     ...<string, mixed>,
 * }
 * @phpstan-type ApiCreateUserOption array{
 *     created_at?: string,
 *     email: string,
 *     full_name?: string,
 *     login_name?: string,
 *     must_change_password?: bool,
 *     password?: string,
 *     restricted?: bool,
 *     send_notify?: bool,
 *     source_id?: int,
 *     username: string,
 *     visibility?: string,
 *     ...<string, mixed>,
 * }
 * @phpstan-type ApiCreateVariableOption array{description?: string, value: string, ...<string, mixed>}
 * @phpstan-type ApiCreateWikiPageOptions array{content_base64?: string, message?: string, title?: string, ...<string, mixed>}
 * @phpstan-type ApiCron array{exec_times?: int, name?: string, next?: string, prev?: string, schedule?: string, ...<string, mixed>}
 * @phpstan-type ApiCurrentAccessToken array{
 *     created_at?: string,
 *     id?: int,
 *     last_used_at?: string,
 *     name?: string,
 *     scopes?: list<string>,
 *     user?: ApiUserMeta,
 *     ...<string, mixed>,
 * }
 * @phpstan-type ApiDeleteEmailOption array{emails?: list<string>, ...<string, mixed>}
 * @phpstan-type ApiDeleteFileOptions array{
 *     author?: ApiIdentity,
 *     branch?: string,
 *     committer?: ApiIdentity,
 *     dates?: ApiCommitDateOptions,
 *     force_push?: bool,
 *     message?: string,
 *     new_branch?: string,
 *     sha: string,
 *     signoff?: bool,
 *     ...<string, mixed>,
 * }
 * @phpstan-type ApiDeployKey array{
 *     created_at?: string,
 *     fingerprint?: string,
 *     id?: int,
 *     key?: string,
 *     key_id?: int,
 *     key_type?: string,
 *     read_only?: bool,
 *     repository?: ApiRepository,
 *     title?: string,
 *     token?: string,
 *     url?: string,
 *     ...<string, mixed>,
 * }
 * @phpstan-type ApiDismissPullReviewOptions array{message?: string, priors?: bool, ...<string, mixed>}
 * @phpstan-type ApiEditActionRunnerOption array{disabled: bool, ...<string, mixed>}
 * @phpstan-type ApiEditAttachmentOptions array{name?: string, ...<string, mixed>}
 * @phpstan-type ApiEditBranchProtectionOption array{
 *     approvals_whitelist_teams?: list<string>,
 *     approvals_whitelist_username?: list<string>,
 *     block_admin_merge_override?: bool,
 *     block_on_codeowner_reviews?: bool,
 *     block_on_official_review_requests?: bool,
 *     block_on_outdated_branch?: bool,
 *     block_on_rejected_reviews?: bool,
 *     bypass_allowlist_teams?: list<string>,
 *     bypass_allowlist_usernames?: list<string>,
 *     dismiss_stale_approvals?: bool,
 *     enable_approvals_whitelist?: bool,
 *     enable_bypass_allowlist?: bool,
 *     enable_force_push?: bool,
 *     enable_force_push_allowlist?: bool,
 *     enable_merge_whitelist?: bool,
 *     enable_push?: bool,
 *     enable_push_whitelist?: bool,
 *     enable_status_check?: bool,
 *     force_push_allowlist_deploy_keys?: bool,
 *     force_push_allowlist_teams?: list<string>,
 *     force_push_allowlist_usernames?: list<string>,
 *     ignore_stale_approvals?: bool,
 *     merge_whitelist_teams?: list<string>,
 *     merge_whitelist_usernames?: list<string>,
 *     priority?: int,
 *     protected_file_patterns?: string,
 *     push_whitelist_deploy_keys?: bool,
 *     push_whitelist_teams?: list<string>,
 *     push_whitelist_usernames?: list<string>,
 *     require_signed_commits?: bool,
 *     required_approvals?: int,
 *     status_check_contexts?: list<string>,
 *     unprotected_file_patterns?: string,
 *     ...<string, mixed>,
 * }
 * @phpstan-type ApiEditDeadlineOption array{due_date: string, ...<string, mixed>}
 * @phpstan-type ApiEditGitHookOption array{content?: string, ...<string, mixed>}
 * @phpstan-type ApiEditHookOption array{
 *     active?: bool,
 *     authorization_header?: string,
 *     branch_filter?: string,
 *     config?: array<string, string>,
 *     events?: list<string>,
 *     name?: string,
 *     ...<string, mixed>,
 * }
 * @phpstan-type ApiEditIssueCommentOption array{body: string, ...<string, mixed>}
 * @phpstan-type ApiEditIssueOption array{
 *     assignee?: string,
 *     assignees?: list<string>,
 *     body?: string,
 *     content_version?: int,
 *     due_date?: string,
 *     milestone?: int,
 *     projects?: list<int>,
 *     ref?: string,
 *     state?: string,
 *     title?: string,
 *     unset_due_date?: bool,
 *     ...<string, mixed>,
 * }
 * @phpstan-type ApiEditLabelOption array{color?: string, description?: string, exclusive?: bool, is_archived?: bool, name?: string, ...<string, mixed>}
 * @phpstan-type ApiEditMilestoneOption array{description?: string, due_on?: string, state?: string, title?: string, ...<string, mixed>}
 * @phpstan-type ApiEditOrgOption array{
 *     description?: string,
 *     email?: string,
 *     full_name?: string,
 *     location?: string,
 *     repo_admin_change_team_access?: bool,
 *     visibility?: string,
 *     website?: string,
 *     ...<string, mixed>,
 * }
 * @phpstan-type ApiEditProjectColumnOption array{color?: string, sorting?: int, title?: string, ...<string, mixed>}
 * @phpstan-type ApiEditProjectOption array{card_type?: string, description?: string, state?: string, title?: string, ...<string, mixed>}
 * @phpstan-type ApiEditPullRequestOption array{
 *     allow_maintainer_edit?: bool,
 *     assignee?: string,
 *     assignees?: list<string>,
 *     base?: string,
 *     body?: string,
 *     content_version?: int,
 *     due_date?: string,
 *     labels?: list<int>,
 *     milestone?: int,
 *     state?: string,
 *     title?: string,
 *     unset_due_date?: bool,
 *     ...<string, mixed>,
 * }
 * @phpstan-type ApiEditReactionOption array{content?: string, ...<string, mixed>}
 * @phpstan-type ApiEditReleaseOption array{
 *     body?: string,
 *     draft?: bool,
 *     name?: string,
 *     prerelease?: bool,
 *     tag_name?: string,
 *     target_commitish?: string,
 *     ...<string, mixed>,
 * }
 * @phpstan-type ApiEditRepoOption array{
 *     allow_fast_forward_only_merge?: bool,
 *     allow_manual_merge?: bool,
 *     allow_merge_commits?: bool,
 *     allow_merge_update?: bool,
 *     allow_rebase?: bool,
 *     allow_rebase_explicit?: bool,
 *     allow_rebase_update?: bool,
 *     allow_squash_merge?: bool,
 *     archived?: bool,
 *     autodetect_manual_merge?: bool,
 *     default_allow_maintainer_edit?: bool,
 *     default_branch?: string,
 *     default_delete_branch_after_merge?: bool,
 *     default_merge_style?: string,
 *     default_update_style?: string,
 *     description?: string,
 *     enable_prune?: bool,
 *     external_tracker?: ApiExternalTracker,
 *     external_wiki?: ApiExternalWiki,
 *     has_actions?: bool,
 *     has_code?: bool,
 *     has_issues?: bool,
 *     has_packages?: bool,
 *     has_projects?: bool,
 *     has_pull_requests?: bool,
 *     has_releases?: bool,
 *     has_wiki?: bool,
 *     ignore_whitespace_conflicts?: bool,
 *     internal_tracker?: ApiInternalTracker,
 *     mirror_interval?: string,
 *     mirror_password?: string,
 *     mirror_token?: string,
 *     mirror_username?: string,
 *     name?: string,
 *     private?: bool,
 *     projects_mode?: string,
 *     template?: bool,
 *     website?: string,
 *     ...<string, mixed>,
 * }
 * @phpstan-type ApiEditTagProtectionOption array{name_pattern?: string, whitelist_teams?: list<string>, whitelist_usernames?: list<string>, ...<string, mixed>}
 * @phpstan-type ApiEditTeamOption array{
 *     can_create_org_repo?: bool,
 *     description?: string,
 *     includes_all_repositories?: bool,
 *     name: string,
 *     permission?: string,
 *     units?: list<string>,
 *     units_map?: array<string, string>,
 *     visibility?: string,
 *     ...<string, mixed>,
 * }
 * @phpstan-type ApiEditUserOption array{
 *     active?: bool,
 *     admin?: bool,
 *     allow_create_organization?: bool,
 *     allow_git_hook?: bool,
 *     allow_import_local?: bool,
 *     description?: string,
 *     email?: string,
 *     full_name?: string,
 *     location?: string,
 *     login_name?: string,
 *     max_repo_creation?: int,
 *     must_change_password?: bool,
 *     password?: string,
 *     prohibit_login?: bool,
 *     restricted?: bool,
 *     source_id: int,
 *     type?: string,
 *     visibility?: string,
 *     website?: string,
 *     ...<string, mixed>,
 * }
 * @phpstan-type ApiEmail array{email?: string, primary?: bool, user_id?: int, username?: string, verified?: bool, ...<string, mixed>}
 * @phpstan-type ApiExternalTracker array{
 *     external_tracker_format?: string,
 *     external_tracker_regexp_pattern?: string,
 *     external_tracker_style?: string,
 *     external_tracker_url?: string,
 *     ...<string, mixed>,
 * }
 * @phpstan-type ApiExternalWiki array{external_wiki_url?: string, ...<string, mixed>}
 * @phpstan-type ApiFileCommitResponse array{
 *     author?: ApiCommitUser,
 *     committer?: ApiCommitUser,
 *     created?: string,
 *     html_url?: string,
 *     message?: string,
 *     parents?: list<ApiCommitMeta>,
 *     sha?: string,
 *     tree?: ApiCommitMeta,
 *     url?: string,
 *     ...<string, mixed>,
 * }
 * @phpstan-type ApiFileDeleteResponse array{commit?: ApiFileCommitResponse, content?: mixed, verification?: ApiPayloadCommitVerification, ...<string, mixed>}
 * @phpstan-type ApiFileLinksResponse array{git?: string|null, html?: string|null, self?: string|null, ...<string, mixed>}
 * @phpstan-type ApiFileResponse array{
 *     commit?: ApiFileCommitResponse,
 *     content?: ApiContentsResponse,
 *     verification?: ApiPayloadCommitVerification,
 *     ...<string, mixed>,
 * }
 * @phpstan-type ApiFilesResponse array{
 *     commit?: ApiFileCommitResponse,
 *     files?: list<ApiContentsResponse>,
 *     verification?: ApiPayloadCommitVerification,
 *     ...<string, mixed>,
 * }
 * @phpstan-type ApiGPGKey ApiGPGKeyDetails&array{subkeys?: list<ApiGPGKeyDetails>, ...<string, mixed>}
 * @phpstan-type ApiGPGKeyDetails array{
 *     can_certify?: bool,
 *     can_encrypt_comms?: bool,
 *     can_encrypt_storage?: bool,
 *     can_sign?: bool,
 *     created_at?: string,
 *     emails?: list<ApiGPGKeyEmail>,
 *     expires_at?: string,
 *     id?: int,
 *     key_id?: string,
 *     primary_key_id?: string,
 *     public_key?: string,
 *     verified?: bool,
 *     ...<string, mixed>,
 * }
 * @phpstan-type ApiGPGKeyEmail array{email?: string, verified?: bool, ...<string, mixed>}
 * @phpstan-type ApiGeneralAPISettings array{
 *     default_git_trees_per_page?: int,
 *     default_max_blob_size?: int,
 *     default_max_response_size?: int,
 *     default_paging_num?: int,
 *     max_response_items?: int,
 *     ...<string, mixed>,
 * }
 * @phpstan-type ApiGeneralAttachmentSettings array{allowed_types?: string, enabled?: bool, max_files?: int, max_size?: int, ...<string, mixed>}
 * @phpstan-type ApiGeneralRepoSettings array{
 *     http_git_disabled?: bool,
 *     lfs_disabled?: bool,
 *     migrations_disabled?: bool,
 *     mirrors_disabled?: bool,
 *     stars_disabled?: bool,
 *     time_tracking_disabled?: bool,
 *     ...<string, mixed>,
 * }
 * @phpstan-type ApiGeneralUISettings array{allowed_reactions?: list<string>, custom_emojis?: list<string>, default_theme?: string, ...<string, mixed>}
 * @phpstan-type ApiGenerateRepoOption array{
 *     avatar?: bool,
 *     default_branch?: string,
 *     description?: string,
 *     git_content?: bool,
 *     git_hooks?: bool,
 *     labels?: bool,
 *     name: string,
 *     owner: string,
 *     private?: bool,
 *     protected_branch?: bool,
 *     topics?: bool,
 *     webhooks?: bool,
 *     ...<string, mixed>,
 * }
 * @phpstan-type ApiGitBlobResponse array{
 *     content?: string,
 *     encoding?: string,
 *     lfs_oid?: string,
 *     lfs_size?: int,
 *     sha?: string,
 *     size?: int,
 *     url?: string,
 *     ...<string, mixed>,
 * }
 * @phpstan-type ApiGitEntry array{mode?: string, path?: string, sha?: string, size?: int, type?: string, url?: string, ...<string, mixed>}
 * @phpstan-type ApiGitHook array{content?: string, is_active?: bool, name?: string, ...<string, mixed>}
 * @phpstan-type ApiGitObject array{sha?: string, type?: string, url?: string, ...<string, mixed>}
 * @phpstan-type ApiGitTreeResponse array{
 *     page?: int,
 *     sha?: string,
 *     total_count?: int,
 *     tree?: list<ApiGitEntry>,
 *     truncated?: bool,
 *     url?: string,
 *     ...<string, mixed>,
 * }
 * @phpstan-type ApiGitignoreTemplateInfo array{name?: string, source?: string, ...<string, mixed>}
 * @phpstan-type ApiHook array{
 *     active?: bool,
 *     authorization_header?: string,
 *     branch_filter?: string,
 *     config?: array<string, string>,
 *     created_at?: string,
 *     events?: list<string>,
 *     id?: int,
 *     name?: string,
 *     type?: string,
 *     updated_at?: string,
 *     ...<string, mixed>,
 * }
 * @phpstan-type ApiIdentity array{email?: string, name?: string, ...<string, mixed>}
 * @phpstan-type ApiInternalTracker array{
 *     allow_only_contributors_to_track_time?: bool,
 *     enable_issue_dependencies?: bool,
 *     enable_time_tracker?: bool,
 *     ...<string, mixed>,
 * }
 * @phpstan-type ApiIssue array{
 *     assets?: list<ApiAttachment>,
 *     assignee?: ApiUser|null,
 *     assignees?: list<ApiUser>|null,
 *     body?: string,
 *     closed_at?: string|null,
 *     comments?: int,
 *     content_version?: int,
 *     created_at?: string,
 *     due_date?: string|null,
 *     html_url?: string,
 *     id?: int,
 *     is_locked?: bool,
 *     labels?: list<ApiLabel>,
 *     milestone?: ApiMilestone|null,
 *     number?: int,
 *     original_author?: string,
 *     original_author_id?: int,
 *     pin_order?: int,
 *     projects?: list<ApiProject>|null,
 *     pull_request?: ApiPullRequestMeta|null,
 *     ref?: string,
 *     repository?: ApiRepositoryMeta,
 *     state?: string,
 *     time_estimate?: int,
 *     title?: string,
 *     updated_at?: string,
 *     url?: string,
 *     user?: ApiUser,
 *     ...<string, mixed>,
 * }
 * @phpstan-type ApiIssueAssigneesOption array{assignees?: list<string>, ...<string, mixed>}
 * @phpstan-type ApiIssueConfig array{blank_issues_enabled?: bool, contact_links?: list<ApiIssueConfigContactLink>, ...<string, mixed>}
 * @phpstan-type ApiIssueConfigContactLink array{about?: string, name?: string, url?: string, ...<string, mixed>}
 * @phpstan-type ApiIssueConfigValidation array{message?: string, valid?: bool, ...<string, mixed>}
 * @phpstan-type ApiIssueDeadline array{due_date?: string, ...<string, mixed>}
 * @phpstan-type ApiIssueFormField array{
 *     attributes?: array<string, mixed>,
 *     id?: string,
 *     type?: string,
 *     validations?: array<string, mixed>,
 *     visible?: list<string>,
 *     ...<string, mixed>,
 * }
 * @phpstan-type ApiIssueLabelsOption array{labels?: list<mixed>, ...<string, mixed>}
 * @phpstan-type ApiIssueMeta array{index?: int, owner?: string, repo?: string, ...<string, mixed>}
 * @phpstan-type ApiIssueTemplate array{
 *     about?: string,
 *     assignees?: list<string>,
 *     body?: list<ApiIssueFormField>,
 *     content?: string,
 *     file_name?: string,
 *     labels?: list<string>,
 *     name?: string,
 *     ref?: string,
 *     title?: string,
 *     ...<string, mixed>,
 * }
 * @phpstan-type ApiLabel array{
 *     color?: string,
 *     description?: string,
 *     exclusive?: bool,
 *     id?: int,
 *     is_archived?: bool,
 *     name?: string,
 *     url?: string,
 *     ...<string, mixed>,
 * }
 * @phpstan-type ApiLabelTemplate array{color?: string, description?: string, exclusive?: bool, name?: string, ...<string, mixed>}
 * @phpstan-type ApiLicenseTemplateInfo array{body?: string, implementation?: string, key?: string, name?: string, url?: string, ...<string, mixed>}
 * @phpstan-type ApiLicensesTemplateListEntry array{key?: string, name?: string, url?: string, ...<string, mixed>}
 * @phpstan-type ApiLockIssueOption array{lock_reason?: string, ...<string, mixed>}
 * @phpstan-type ApiMarkdownOption array{Context?: string, Mode?: string, Text?: string, Wiki?: bool, ...<string, mixed>}
 * @phpstan-type ApiMarkupOption array{Context?: string, FilePath?: string, Mode?: string, Text?: string, Wiki?: bool, ...<string, mixed>}
 * @phpstan-type ApiMergePullRequestOption array{
 *     delete_branch_after_merge?: bool,
 *     do: string,
 *     force_merge?: bool,
 *     head_commit_id?: string,
 *     merge_commit_id?: string,
 *     merge_message_field?: string,
 *     merge_title_field?: string,
 *     merge_when_checks_succeed?: bool,
 *     ...<string, mixed>,
 * }
 * @phpstan-type ApiMergeUpstreamRequest array{branch?: string, ff_only?: bool, ...<string, mixed>}
 * @phpstan-type ApiMergeUpstreamResponse array{merge_type?: string, ...<string, mixed>}
 * @phpstan-type ApiMigrateRepoOptions array{
 *     auth_password?: string,
 *     auth_token?: string,
 *     auth_username?: string,
 *     aws_access_key_id?: string,
 *     aws_secret_access_key?: string,
 *     clone_addr: string,
 *     description?: string,
 *     issues?: bool,
 *     labels?: bool,
 *     lfs?: bool,
 *     lfs_endpoint?: string,
 *     milestones?: bool,
 *     mirror?: bool,
 *     mirror_interval?: string,
 *     private?: bool,
 *     pull_requests?: bool,
 *     releases?: bool,
 *     repo_name: string,
 *     repo_owner?: string,
 *     service?: string,
 *     uid?: int,
 *     wiki?: bool,
 *     ...<string, mixed>,
 * }
 * @phpstan-type ApiMilestone array{
 *     closed_at?: string,
 *     closed_issues?: int,
 *     created_at?: string,
 *     description?: string,
 *     due_on?: string,
 *     id?: int,
 *     open_issues?: int,
 *     state?: string,
 *     title?: string,
 *     updated_at?: string,
 *     ...<string, mixed>,
 * }
 * @phpstan-type ApiMoveProjectColumnsOption array{column_ids: list<int>, ...<string, mixed>}
 * @phpstan-type ApiMoveProjectIssueOption array{column_id: int, sorting?: int, ...<string, mixed>}
 * @phpstan-type ApiNewIssuePinsAllowed array{issues?: bool, pull_requests?: bool, ...<string, mixed>}
 * @phpstan-type ApiNote array{commit?: ApiCommit, message?: string, ...<string, mixed>}
 * @phpstan-type ApiNotificationCount array{new?: int, ...<string, mixed>}
 * @phpstan-type ApiNotificationSubject array{
 *     html_url?: string,
 *     latest_comment_html_url?: string,
 *     latest_comment_url?: string,
 *     state?: string,
 *     title?: string,
 *     type?: string,
 *     url?: string,
 *     ...<string, mixed>,
 * }
 * @phpstan-type ApiNotificationThread array{
 *     id?: int,
 *     pinned?: bool,
 *     repository?: ApiRepository,
 *     subject?: ApiNotificationSubject,
 *     unread?: bool,
 *     updated_at?: string,
 *     url?: string,
 *     ...<string, mixed>,
 * }
 * @phpstan-type ApiOAuth2Application array{
 *     client_id?: string,
 *     client_secret?: string,
 *     confidential_client?: bool,
 *     created?: string,
 *     id?: int,
 *     name?: string,
 *     redirect_uris?: list<string>,
 *     skip_secondary_authorization?: bool,
 *     ...<string, mixed>,
 * }
 * @phpstan-type ApiOrganization array{
 *     avatar_url?: string,
 *     description?: string,
 *     email?: string,
 *     full_name?: string,
 *     id?: int,
 *     location?: string,
 *     name?: string,
 *     repo_admin_change_team_access?: bool,
 *     username?: string,
 *     visibility?: string,
 *     website?: string,
 *     ...<string, mixed>,
 * }
 * @phpstan-type ApiOrganizationPermissions array{
 *     can_create_repository?: bool,
 *     can_read?: bool,
 *     can_write?: bool,
 *     is_admin?: bool,
 *     is_owner?: bool,
 *     ...<string, mixed>,
 * }
 * @phpstan-type ApiPRBranchInfo array{label?: string, ref?: string, repo?: ApiRepository, repo_id?: int, sha?: string, ...<string, mixed>}
 * @phpstan-type ApiPackage array{
 *     created_at?: string,
 *     creator?: ApiUser,
 *     html_url?: string,
 *     id?: int,
 *     name?: string,
 *     owner?: ApiUser,
 *     repository?: ApiRepository,
 *     type?: string,
 *     version?: string,
 *     ...<string, mixed>,
 * }
 * @phpstan-type ApiPackageFile array{
 *     id?: int,
 *     md5?: string,
 *     name?: string,
 *     sha1?: string,
 *     sha256?: string,
 *     sha512?: string,
 *     size?: int,
 *     ...<string, mixed>,
 * }
 * @phpstan-type ApiPayloadCommit array{
 *     added?: list<string>|null,
 *     author?: ApiPayloadUser,
 *     committer?: ApiPayloadUser,
 *     id?: string,
 *     message?: string,
 *     modified?: list<string>|null,
 *     removed?: list<string>|null,
 *     timestamp?: string,
 *     url?: string,
 *     verification?: ApiPayloadCommitVerification,
 *     ...<string, mixed>,
 * }
 * @phpstan-type ApiPayloadCommitVerification array{payload?: string, reason?: string, signature?: string, signer?: ApiPayloadUser|null, verified?: bool, ...<string, mixed>}
 * @phpstan-type ApiPayloadUser array{email?: string, name?: string, username?: string, ...<string, mixed>}
 * @phpstan-type ApiPermission array{admin?: bool, pull?: bool, push?: bool, ...<string, mixed>}
 * @phpstan-type ApiProject array{
 *     card_type?: string,
 *     closed_at?: string,
 *     created_at?: string,
 *     creator?: ApiUser,
 *     creator_id?: int,
 *     description?: string,
 *     html_url?: string,
 *     id?: int,
 *     is_closed?: bool,
 *     num_closed_issues?: int,
 *     num_issues?: int,
 *     num_open_issues?: int,
 *     owner_id?: int,
 *     repo_id?: int,
 *     state?: string,
 *     template_type?: string,
 *     title?: string,
 *     type?: string,
 *     updated_at?: string,
 *     ...<string, mixed>,
 * }
 * @phpstan-type ApiProjectColumn array{
 *     color?: string,
 *     created_at?: string,
 *     creator?: ApiUser,
 *     default?: bool,
 *     id?: int,
 *     project_id?: int,
 *     sorting?: int,
 *     title?: string,
 *     updated_at?: string,
 *     ...<string, mixed>,
 * }
 * @phpstan-type ApiPublicKey array{
 *     created_at?: string,
 *     fingerprint?: string,
 *     id?: int,
 *     key?: string,
 *     key_type?: string,
 *     last_used_at?: string,
 *     read_only?: bool,
 *     title?: string,
 *     url?: string,
 *     user?: ApiUser,
 *     ...<string, mixed>,
 * }
 * @phpstan-type ApiPullRequest array{
 *     additions?: int,
 *     allow_maintainer_edit?: bool,
 *     assignee?: ApiUser|null,
 *     assignees?: list<ApiUser>,
 *     base?: ApiPRBranchInfo,
 *     body?: string,
 *     changed_files?: int,
 *     closed_at?: string|null,
 *     comments?: int,
 *     content_version?: int,
 *     created_at?: string,
 *     deletions?: int,
 *     diff_url?: string,
 *     draft?: bool,
 *     due_date?: string|null,
 *     head?: ApiPRBranchInfo,
 *     html_url?: string,
 *     id?: int,
 *     is_locked?: bool,
 *     labels?: list<ApiLabel>,
 *     merge_base?: string,
 *     merge_commit_sha?: string|null,
 *     mergeable?: bool,
 *     merged?: bool,
 *     merged_at?: string|null,
 *     merged_by?: ApiUser|null,
 *     milestone?: ApiMilestone|null,
 *     number?: int,
 *     patch_url?: string,
 *     pin_order?: int,
 *     requested_reviewers?: list<ApiUser>,
 *     requested_reviewers_teams?: list<ApiTeam>,
 *     review_comments?: int,
 *     state?: string,
 *     title?: string,
 *     updated_at?: string,
 *     url?: string,
 *     user?: ApiUser,
 *     ...<string, mixed>,
 * }
 * @phpstan-type ApiPullRequestMeta array{draft?: bool, html_url?: string, merged?: bool, merged_at?: string, ...<string, mixed>}
 * @phpstan-type ApiPullRequestMinimal array{
 *     base?: ApiPullRequestMinimalHead,
 *     head?: ApiPullRequestMinimalHead,
 *     id?: int,
 *     number?: int,
 *     url?: string,
 *     ...<string, mixed>,
 * }
 * @phpstan-type ApiPullRequestMinimalHead array{ref?: string, repo?: ApiPullRequestMinimalHeadRepo, sha?: string, ...<string, mixed>}
 * @phpstan-type ApiPullRequestMinimalHeadRepo array{id?: int, name?: string, url?: string, ...<string, mixed>}
 * @phpstan-type ApiPullReview array{
 *     body?: string,
 *     comments_count?: int,
 *     commit_id?: string,
 *     dismissed?: bool,
 *     html_url?: string,
 *     id?: int,
 *     official?: bool,
 *     pull_request_url?: string,
 *     stale?: bool,
 *     state?: string,
 *     submitted_at?: string,
 *     team?: ApiTeam,
 *     updated_at?: string,
 *     user?: ApiUser,
 *     ...<string, mixed>,
 * }
 * @phpstan-type ApiPullReviewComment array{
 *     body?: string,
 *     commit_id?: string,
 *     created_at?: string,
 *     diff_hunk?: string,
 *     html_url?: string,
 *     id?: int,
 *     original_commit_id?: string,
 *     original_position?: int,
 *     path?: string,
 *     position?: int,
 *     pull_request_review_id?: int,
 *     pull_request_url?: string,
 *     resolver?: ApiUser,
 *     updated_at?: string,
 *     user?: ApiUser,
 *     ...<string, mixed>,
 * }
 * @phpstan-type ApiPullReviewRequestOptions array{reviewers?: list<string>, team_reviewers?: list<string>, ...<string, mixed>}
 * @phpstan-type ApiPushMirror array{
 *     created?: string,
 *     interval?: string,
 *     last_error?: string,
 *     last_update?: string,
 *     remote_address?: string,
 *     remote_name?: string,
 *     repo_name?: string,
 *     sync_on_commit?: bool,
 *     ...<string, mixed>,
 * }
 * @phpstan-type ApiReaction array{content?: string, created_at?: string, user?: ApiUser, ...<string, mixed>}
 * @phpstan-type ApiReference array{object?: ApiGitObject, ref?: string, url?: string, ...<string, mixed>}
 * @phpstan-type ApiRelease array{
 *     assets?: list<ApiAttachment>,
 *     author?: ApiUser,
 *     body?: string,
 *     created_at?: string,
 *     draft?: bool,
 *     html_url?: string,
 *     id?: int,
 *     name?: string,
 *     prerelease?: bool,
 *     published_at?: string,
 *     tag_name?: string,
 *     tarball_url?: string,
 *     target_commitish?: string,
 *     upload_url?: string,
 *     url?: string,
 *     zipball_url?: string,
 *     ...<string, mixed>,
 * }
 * @phpstan-type ApiRenameBranchRepoOption array{name: string, ...<string, mixed>}
 * @phpstan-type ApiRenameOrgOption array{new_name: string, ...<string, mixed>}
 * @phpstan-type ApiRenameUserOption array{new_username: string, ...<string, mixed>}
 * @phpstan-type ApiRepoCollaboratorPermission array{permission?: string, role_name?: string, user?: ApiUser, ...<string, mixed>}
 * @phpstan-type ApiRepoCommit array{
 *     author?: ApiCommitUser,
 *     committer?: ApiCommitUser,
 *     message?: string,
 *     tree?: ApiCommitMeta,
 *     url?: string,
 *     verification?: ApiPayloadCommitVerification,
 *     ...<string, mixed>,
 * }
 * @phpstan-type ApiRepoTopicOptions array{topics?: list<string>, ...<string, mixed>}
 * @phpstan-type ApiRepoTransfer array{doer?: ApiUser, recipient?: ApiUser, teams?: list<ApiTeam>, ...<string, mixed>}
 * @phpstan-type ApiRepository ApiRepositoryDetails&array{parent?: ApiRepositoryDetails|null, ...<string, mixed>}
 * @phpstan-type ApiRepositoryDetails array{
 *     allow_fast_forward_only_merge?: bool,
 *     allow_manual_merge?: bool,
 *     allow_merge_commits?: bool,
 *     allow_merge_update?: bool,
 *     allow_rebase?: bool,
 *     allow_rebase_explicit?: bool,
 *     allow_rebase_update?: bool,
 *     allow_squash_merge?: bool,
 *     archived?: bool,
 *     archived_at?: string,
 *     autodetect_manual_merge?: bool,
 *     avatar_url?: string,
 *     branch_count?: int,
 *     clone_url?: string,
 *     created_at?: string,
 *     default_allow_maintainer_edit?: bool,
 *     default_branch?: string,
 *     default_delete_branch_after_merge?: bool,
 *     default_merge_style?: string,
 *     default_target_branch?: string,
 *     default_update_style?: string,
 *     description?: string,
 *     empty?: bool,
 *     external_tracker?: ApiExternalTracker,
 *     external_wiki?: ApiExternalWiki,
 *     fork?: bool,
 *     forks_count?: int,
 *     full_name?: string,
 *     has_actions?: bool,
 *     has_code?: bool,
 *     has_issues?: bool,
 *     has_packages?: bool,
 *     has_projects?: bool,
 *     has_pull_requests?: bool,
 *     has_releases?: bool,
 *     has_wiki?: bool,
 *     html_url?: string,
 *     id?: int,
 *     ignore_whitespace_conflicts?: bool,
 *     internal?: bool,
 *     internal_tracker?: ApiInternalTracker,
 *     language?: string,
 *     languages_url?: string,
 *     licenses?: list<string>,
 *     link?: string,
 *     mirror?: bool,
 *     mirror_interval?: string,
 *     mirror_last_sync_at?: string,
 *     mirror_updated?: string,
 *     name?: string,
 *     object_format_name?: string,
 *     open_issues_count?: int,
 *     open_pr_counter?: int,
 *     original_url?: string,
 *     owner?: ApiUser,
 *     permissions?: ApiPermission,
 *     private?: bool,
 *     projects_mode?: string,
 *     release_counter?: int,
 *     repo_transfer?: ApiRepoTransfer,
 *     size?: int,
 *     ssh_url?: string,
 *     stars_count?: int,
 *     template?: bool,
 *     topics?: list<string>,
 *     updated_at?: string,
 *     url?: string,
 *     watchers_count?: int,
 *     website?: string,
 *     ...<string, mixed>,
 * }
 * @phpstan-type ApiRepositoryMeta array{full_name?: string, id?: int, name?: string, owner?: string, ...<string, mixed>}
 * @phpstan-type ApiRunDetails array{html_url?: string, run_url?: string, workflow_run_id?: int, ...<string, mixed>}
 * @phpstan-type ApiSearchResults array{data?: list<ApiRepository>, ok?: bool, ...<string, mixed>}
 * @phpstan-type ApiSecret array{created_at?: string, description?: string, name?: string, ...<string, mixed>}
 * @phpstan-type ApiServerVersion array{version?: string, ...<string, mixed>}
 * @phpstan-type ApiStopWatch array{
 *     created?: string,
 *     duration?: string,
 *     issue_index?: int,
 *     issue_title?: string,
 *     repo_name?: string,
 *     repo_owner_name?: string,
 *     seconds?: int,
 *     ...<string, mixed>,
 * }
 * @phpstan-type ApiSubmitPullReviewOptions array{body?: string, event?: string, ...<string, mixed>}
 * @phpstan-type ApiTag array{
 *     commit?: ApiCommitMeta,
 *     id?: string,
 *     message?: string,
 *     name?: string,
 *     tarball_url?: string,
 *     zipball_url?: string,
 *     ...<string, mixed>,
 * }
 * @phpstan-type ApiTagProtection array{
 *     created_at?: string,
 *     id?: int,
 *     name_pattern?: string,
 *     updated_at?: string,
 *     whitelist_teams?: list<string>,
 *     whitelist_usernames?: list<string>,
 *     ...<string, mixed>,
 * }
 * @phpstan-type ApiTeam array{
 *     can_create_org_repo?: bool,
 *     description?: string,
 *     id?: int,
 *     includes_all_repositories?: bool,
 *     name?: string,
 *     organization?: ApiOrganization,
 *     permission?: string,
 *     units?: list<string>,
 *     units_map?: array<string, string>,
 *     visibility?: string,
 *     ...<string, mixed>,
 * }
 * @phpstan-type ApiTimelineComment array{
 *     assignee?: ApiUser,
 *     assignee_team?: ApiTeam,
 *     body?: string,
 *     created_at?: string,
 *     dependent_issue?: ApiIssue,
 *     html_url?: string,
 *     id?: int,
 *     issue_url?: string,
 *     label?: ApiLabel,
 *     milestone?: ApiMilestone,
 *     new_ref?: string,
 *     new_title?: string,
 *     old_milestone?: ApiMilestone,
 *     old_project_id?: int,
 *     old_ref?: string,
 *     old_title?: string,
 *     project_id?: int,
 *     pull_request_url?: string,
 *     ref_action?: string,
 *     ref_comment?: ApiComment,
 *     ref_commit_sha?: string,
 *     ref_issue?: ApiIssue,
 *     removed_assignee?: bool,
 *     resolve_doer?: ApiUser,
 *     review_id?: int,
 *     tracked_time?: ApiTrackedTime,
 *     type?: string,
 *     updated_at?: string,
 *     user?: ApiUser,
 *     ...<string, mixed>,
 * }
 * @phpstan-type ApiTopicListResponse array{topics?: list<ApiTopicResponse>, ...<string, mixed>}
 * @phpstan-type ApiTopicName array{topics?: list<string>, ...<string, mixed>}
 * @phpstan-type ApiTopicResponse array{created?: string, id?: int, repo_count?: int, topic_name?: string, updated?: string, ...<string, mixed>}
 * @phpstan-type ApiTrackedTime array{
 *     created?: string,
 *     id?: int,
 *     issue?: ApiIssue,
 *     issue_id?: int,
 *     time?: int,
 *     user_id?: int,
 *     user_name?: string,
 *     ...<string, mixed>,
 * }
 * @phpstan-type ApiTransferRepoOption array{new_owner: string, team_ids?: list<int>, ...<string, mixed>}
 * @phpstan-type ApiUpdateBranchProtectionPriories array{ids?: list<int>, ...<string, mixed>}
 * @phpstan-type ApiUpdateBranchRepoOption array{force?: bool, new_commit_id: string, old_commit_id?: string, ...<string, mixed>}
 * @phpstan-type ApiUpdateFileOptions array{
 *     author?: ApiIdentity,
 *     branch?: string,
 *     committer?: ApiIdentity,
 *     content: string,
 *     dates?: ApiCommitDateOptions,
 *     force_push?: bool,
 *     from_path?: string,
 *     message?: string,
 *     new_branch?: string,
 *     sha?: string,
 *     signoff?: bool,
 *     ...<string, mixed>,
 * }
 * @phpstan-type ApiUpdateRepoAvatarOption array{image?: string, ...<string, mixed>}
 * @phpstan-type ApiUpdateUserAvatarOption array{image?: string, ...<string, mixed>}
 * @phpstan-type ApiUpdateVariableOption array{description?: string, name?: string, value: string, ...<string, mixed>}
 * @phpstan-type ApiUser array{
 *     active?: bool,
 *     avatar_url?: string,
 *     created?: string,
 *     description?: string,
 *     email?: string,
 *     followers_count?: int,
 *     following_count?: int,
 *     full_name?: string,
 *     html_url?: string,
 *     id?: int,
 *     is_admin?: bool,
 *     language?: string,
 *     last_login?: string,
 *     location?: string,
 *     login?: string,
 *     login_name?: string,
 *     prohibit_login?: bool,
 *     restricted?: bool,
 *     source_id?: int,
 *     starred_repos_count?: int,
 *     type?: string,
 *     username?: string,
 *     visibility?: string,
 *     website?: string,
 *     ...<string, mixed>,
 * }
 * @phpstan-type ApiUserBadgeOption array{badge_slugs?: list<string>, ...<string, mixed>}
 * @phpstan-type ApiUserHeatmapData array{contributions?: int, timestamp?: int, ...<string, mixed>}
 * @phpstan-type ApiUserMeta array{id?: int, login?: string, ...<string, mixed>}
 * @phpstan-type ApiUserSettings array{
 *     description?: string,
 *     diff_view_style?: string,
 *     full_name?: string,
 *     hide_activity?: bool,
 *     hide_email?: bool,
 *     language?: string,
 *     location?: string,
 *     theme?: string,
 *     website?: string,
 *     ...<string, mixed>,
 * }
 * @phpstan-type ApiUserSettingsOptions array{
 *     description?: string,
 *     diff_view_style?: string,
 *     full_name?: string,
 *     hide_activity?: bool,
 *     hide_email?: bool,
 *     language?: string,
 *     location?: string,
 *     theme?: string,
 *     website?: string,
 *     ...<string, mixed>,
 * }
 * @phpstan-type ApiWatchInfo array{
 *     created_at?: string,
 *     ignored?: bool,
 *     reason?: mixed,
 *     repository_url?: string,
 *     subscribed?: bool,
 *     url?: string,
 *     ...<string, mixed>,
 * }
 * @phpstan-type ApiWikiCommit array{author?: ApiCommitUser, commiter?: ApiCommitUser, message?: string, sha?: string, ...<string, mixed>}
 * @phpstan-type ApiWikiCommitList array{commits?: list<ApiWikiCommit>, count?: int, ...<string, mixed>}
 * @phpstan-type ApiWikiPage array{
 *     commit_count?: int,
 *     content_base64?: string,
 *     footer?: string,
 *     html_url?: string,
 *     last_commit?: ApiWikiCommit,
 *     sidebar?: string,
 *     sub_url?: string,
 *     title?: string,
 *     ...<string, mixed>,
 * }
 * @phpstan-type ApiWikiPageMetaData array{html_url?: string, last_commit?: ApiWikiCommit, sub_url?: string, title?: string, ...<string, mixed>}
 */
final class PayloadTypes
{
}
