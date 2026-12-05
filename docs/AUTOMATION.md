# Actions and automation

This reference follows the Gitea 28.4.0 REST specification and its [MIT notices](../licenses/GITEA-MIT.txt).

Use actions() for the initial workflow and run reads. Use actionAutomation(), actionRunners() and actionConfiguration() for the remaining Actions operations. Artifact archives and logs return PSR-7 streams. Dispatches return run details when requested and available, or null on HTTP 204.

Use unencoded names. Option and query arrays take the fields defined by Gitea. Pass paginated methods to ResultPager to iterate all pages.


## actionAutomation()

| Method | HTTP route under /api/v1 | Gitea operation |
| --- | --- | --- |
| `workflow()` | `GET /repos/{owner}/{repo}/actions/workflows/{workflow_id}` | `ActionsGetWorkflow` |
| `enableWorkflow()` | `PUT /repos/{owner}/{repo}/actions/workflows/{workflow_id}/enable` | `ActionsEnableWorkflow` |
| `disableWorkflow()` | `PUT /repos/{owner}/{repo}/actions/workflows/{workflow_id}/disable` | `ActionsDisableWorkflow` |
| `dispatchWorkflow()` | `POST /repos/{owner}/{repo}/actions/workflows/{workflow_id}/dispatches` | `ActionsDispatchWorkflow` |
| `repositoryRuns()` | `GET /repos/{owner}/{repo}/actions/runs` | `getWorkflowRuns` |
| `organizationRuns()` | `GET /orgs/{org}/actions/runs` | `getOrgWorkflowRuns` |
| `userRuns()` | `GET /user/actions/runs` | `getUserWorkflowRuns` |
| `adminRuns()` | `GET /admin/actions/runs` | `listAdminWorkflowRuns` |
| `repositoryJobs()` | `GET /repos/{owner}/{repo}/actions/jobs` | `listWorkflowJobs` |
| `organizationJobs()` | `GET /orgs/{org}/actions/jobs` | `getOrgWorkflowJobs` |
| `userJobs()` | `GET /user/actions/jobs` | `getUserWorkflowJobs` |
| `adminJobs()` | `GET /admin/actions/jobs` | `listAdminWorkflowJobs` |
| `job()` | `GET /repos/{owner}/{repo}/actions/jobs/{job_id}` | `getWorkflowJob` |
| `tasks()` | `GET /repos/{owner}/{repo}/actions/tasks` | `ListActionTasks` |
| `attempt()` | `GET /repos/{owner}/{repo}/actions/runs/{run}/attempts/{attempt}` | `getWorkflowRunAttempt` |
| `attemptJobs()` | `GET /repos/{owner}/{repo}/actions/runs/{run}/attempts/{attempt}/jobs` | `listWorkflowRunAttemptJobs` |
| `deleteRun()` | `DELETE /repos/{owner}/{repo}/actions/runs/{run}` | `deleteActionRun` |
| `approveRun()` | `POST /repos/{owner}/{repo}/actions/runs/{run}/approve` | `approveWorkflowRun` |
| `cancelRun()` | `POST /repos/{owner}/{repo}/actions/runs/{run}/cancel` | `cancelWorkflowRun` |
| `forceCancelRun()` | `POST /repos/{owner}/{repo}/actions/runs/{run}/force-cancel` | `forceCancelWorkflowRun` |
| `rerun()` | `POST /repos/{owner}/{repo}/actions/runs/{run}/rerun` | `rerunWorkflowRun` |
| `rerunFailedJobs()` | `POST /repos/{owner}/{repo}/actions/runs/{run}/rerun-failed-jobs` | `rerunFailedWorkflowRun` |
| `rerunJob()` | `POST /repos/{owner}/{repo}/actions/runs/{run}/jobs/{job_id}/rerun` | `rerunWorkflowJob` |
| `artifacts()` | `GET /repos/{owner}/{repo}/actions/artifacts` | `getArtifacts` |
| `runArtifacts()` | `GET /repos/{owner}/{repo}/actions/runs/{run}/artifacts` | `getArtifactsOfRun` |
| `artifact()` | `GET /repos/{owner}/{repo}/actions/artifacts/{artifact_id}` | `getArtifact` |
| `downloadArtifact()` | `GET /repos/{owner}/{repo}/actions/artifacts/{artifact_id}/zip` | `downloadArtifact` |
| `deleteArtifact()` | `DELETE /repos/{owner}/{repo}/actions/artifacts/{artifact_id}` | `deleteArtifact` |
| `jobLogs()` | `GET /repos/{owner}/{repo}/actions/jobs/{job_id}/logs` | `downloadActionsRunJobLogs` |
| `runLogs()` | `GET /repos/{owner}/{repo}/actions/runs/{run}/logs` | `getWorkflowRunLogs` |

## actionRunners()

| Method | HTTP route under /api/v1 | Gitea operation |
| --- | --- | --- |
| `repositoryRunners()` | `GET /repos/{owner}/{repo}/actions/runners` | `getRepoRunners` |
| `repositoryRunner()` | `GET /repos/{owner}/{repo}/actions/runners/{runner_id}` | `getRepoRunner` |
| `createRepositoryRegistrationToken()` | `POST /repos/{owner}/{repo}/actions/runners/registration-token` | `repoCreateRunnerRegistrationToken` |
| `updateRepositoryRunner()` | `PATCH /repos/{owner}/{repo}/actions/runners/{runner_id}` | `updateRepoRunner` |
| `deleteRepositoryRunner()` | `DELETE /repos/{owner}/{repo}/actions/runners/{runner_id}` | `deleteRepoRunner` |
| `organizationRunners()` | `GET /orgs/{org}/actions/runners` | `getOrgRunners` |
| `organizationRunner()` | `GET /orgs/{org}/actions/runners/{runner_id}` | `getOrgRunner` |
| `createOrganizationRegistrationToken()` | `POST /orgs/{org}/actions/runners/registration-token` | `orgCreateRunnerRegistrationToken` |
| `updateOrganizationRunner()` | `PATCH /orgs/{org}/actions/runners/{runner_id}` | `updateOrgRunner` |
| `deleteOrganizationRunner()` | `DELETE /orgs/{org}/actions/runners/{runner_id}` | `deleteOrgRunner` |
| `userRunners()` | `GET /user/actions/runners` | `getUserRunners` |
| `userRunner()` | `GET /user/actions/runners/{runner_id}` | `getUserRunner` |
| `createUserRegistrationToken()` | `POST /user/actions/runners/registration-token` | `userCreateRunnerRegistrationToken` |
| `updateUserRunner()` | `PATCH /user/actions/runners/{runner_id}` | `updateUserRunner` |
| `deleteUserRunner()` | `DELETE /user/actions/runners/{runner_id}` | `deleteUserRunner` |
| `adminRunners()` | `GET /admin/actions/runners` | `getAdminRunners` |
| `adminRunner()` | `GET /admin/actions/runners/{runner_id}` | `getAdminRunner` |
| `createAdminRegistrationToken()` | `POST /admin/actions/runners/registration-token` | `adminCreateRunnerRegistrationToken` |
| `updateAdminRunner()` | `PATCH /admin/actions/runners/{runner_id}` | `updateAdminRunner` |
| `deleteAdminRunner()` | `DELETE /admin/actions/runners/{runner_id}` | `deleteAdminRunner` |

## actionConfiguration()

| Method | HTTP route under /api/v1 | Gitea operation |
| --- | --- | --- |
| `repositorySecrets()` | `GET /repos/{owner}/{repo}/actions/secrets` | `repoListActionsSecrets` |
| `putRepositorySecret()` | `PUT /repos/{owner}/{repo}/actions/secrets/{secretname}` | `updateRepoSecret` |
| `deleteRepositorySecret()` | `DELETE /repos/{owner}/{repo}/actions/secrets/{secretname}` | `deleteRepoSecret` |
| `organizationSecrets()` | `GET /orgs/{org}/actions/secrets` | `orgListActionsSecrets` |
| `putOrganizationSecret()` | `PUT /orgs/{org}/actions/secrets/{secretname}` | `updateOrgSecret` |
| `deleteOrganizationSecret()` | `DELETE /orgs/{org}/actions/secrets/{secretname}` | `deleteOrgSecret` |
| `putUserSecret()` | `PUT /user/actions/secrets/{secretname}` | `updateUserSecret` |
| `deleteUserSecret()` | `DELETE /user/actions/secrets/{secretname}` | `deleteUserSecret` |
| `repositoryVariables()` | `GET /repos/{owner}/{repo}/actions/variables` | `getRepoVariablesList` |
| `repositoryVariable()` | `GET /repos/{owner}/{repo}/actions/variables/{variablename}` | `getRepoVariable` |
| `createRepositoryVariable()` | `POST /repos/{owner}/{repo}/actions/variables/{variablename}` | `createRepoVariable` |
| `updateRepositoryVariable()` | `PUT /repos/{owner}/{repo}/actions/variables/{variablename}` | `updateRepoVariable` |
| `deleteRepositoryVariable()` | `DELETE /repos/{owner}/{repo}/actions/variables/{variablename}` | `deleteRepoVariable` |
| `organizationVariables()` | `GET /orgs/{org}/actions/variables` | `getOrgVariablesList` |
| `organizationVariable()` | `GET /orgs/{org}/actions/variables/{variablename}` | `getOrgVariable` |
| `createOrganizationVariable()` | `POST /orgs/{org}/actions/variables/{variablename}` | `createOrgVariable` |
| `updateOrganizationVariable()` | `PUT /orgs/{org}/actions/variables/{variablename}` | `updateOrgVariable` |
| `deleteOrganizationVariable()` | `DELETE /orgs/{org}/actions/variables/{variablename}` | `deleteOrgVariable` |
| `userVariables()` | `GET /user/actions/variables` | `getUserVariablesList` |
| `userVariable()` | `GET /user/actions/variables/{variablename}` | `getUserVariable` |
| `createUserVariable()` | `POST /user/actions/variables/{variablename}` | `createUserVariable` |
| `updateUserVariable()` | `PUT /user/actions/variables/{variablename}` | `updateUserVariable` |
| `deleteUserVariable()` | `DELETE /user/actions/variables/{variablename}` | `deleteUserVariable` |
