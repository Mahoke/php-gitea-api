"""Build populated synthetic response fixtures from Gitea's pinned Swagger JSON."""

import argparse
import base64
import hashlib
import json
import re
from pathlib import Path

FIXTURES = Path(__file__).parent / 'Fixtures'
HOST = 'https://gitea.example'
REPOSITORY = HOST + '/studio/weather-station'
STAMP = '2026-07-14T09:30:00Z'
SHA = '6412ed9b309dbfa094412efae0416bb4815b9852'
SWAGGER_SHA256 = '54b25d6d9f25fb00ab8280ebd8b834809a740b96a60c5396355a1a2529fe88f0'
YAML = base64.b64encode(b'name: Deploy\non: workflow_dispatch\njobs: {}\n').decode()

STRINGS = {
    'actor': 'morgan',
    'arch': 'amd64',
    'archived_at': STAMP,
    'body': 'Deploy the sensor dashboard to staging.',
    'branch': 'release/production',
    'clone_url': REPOSITORY + '.git',
    'color': '1d76db',
    'conclusion': 'success',
    'content': 'Fixture content for the weather station.',
    'content_base64': YAML,
    'description': 'Weather station dashboard and sensor collector.',
    'display_title': 'Deploy sensor dashboard',
    'email': 'morgan@example.invalid',
    'encoding': 'base64',
    'event': 'workflow_dispatch',
    'file_name': 'dashboard.zip',
    'filename': 'dashboard.zip',
    'full_name': 'Morgan Rivers',
    'head_branch': 'release/production',
    'language': 'en-US',
    'login': 'morgan',
    'login_name': 'morgan',
    'message': 'Add sensor calibration workflow',
    'mode': '100644',
    'name': 'weather-station',
    'parent': 'studio',
    'path': '.gitea/workflows/deploy.yml',
    'ref': 'release/production',
    'repository': 'studio/weather-station',
    'runner_name': 'linux-x64',
    'ssh_url': 'git@gitea.example:studio/weather-station.git',
    'status': 'completed',
    'tag_name': 'v1.4.0',
    'title': 'Calibrate outdoor sensors',
    'token': 'synthetic-runner-token',
    'type': 'file',
    'username': 'morgan',
    'version': '1.4.0',
    'workflow_id': 'deploy.yml',
}

# Keep resource-specific values coherent where several fields describe one object.
OVERRIDES = {
    'APIError': {'message': 'Gitea could not complete this request.', 'url': HOST + '/api/swagger'},
    'AccessToken': {'name': 'dashboard-reader', 'scopes': ['read:repository'], 'token_last_eight': 'adc8f742'},
    'ActionArtifact': {'name': 'dashboard-linux-x64', 'size_in_bytes': 42863},
    'ActionWorkflow': {'id': 'deploy.yml', 'name': 'Deploy', 'state': 'active'},
    'ActionWorkflowJob': {'name': 'deploy-staging', 'runner_name': 'linux-x64'},
    'ActionWorkflowStep': {'name': 'Publish dashboard'},
    'ActionWorkflowRun': {'previous_attempt_url': None, 'run_attempt': 1},
    'ContentsResponse': {'content': YAML, 'name': 'deploy.yml', 'target': None, 'submodule_git_url': None},
    'ContentsExtResponse': {'dir_contents': [{'fixture_model': 'ContentsResponse'}]},
    'Email': {'email': 'morgan@example.invalid', 'primary': True, 'verified': True},
    'GeneralAPISettings': {'default_paging_num': 30, 'max_response_items': 50},
    'GeneralAttachmentSettings': {'allowed_types': 'image/png,image/jpeg,application/pdf', 'max_files': 5},
    'GetFilesOptions': {'files': ['.gitea/workflows/deploy.yml', 'docs/calibration.md']},
    'Issue': {'title': 'Calibrate outdoor sensors', 'state': 'open', 'body': 'Readings drift by two degrees.'},
    'Package': {'name': 'sensor-dashboard', 'version': '1.4.0', 'type': 'generic'},
    'PullRequest': {'title': 'Publish the new dashboard', 'state': 'closed', 'merged': True},
    'Repository': {'name': 'weather-station', 'full_name': 'studio/weather-station', 'default_branch': 'main'},
    'ServerVersion': {'version': '28.4.0'},
    'User': {'login': 'morgan', 'username': 'morgan', 'full_name': 'Morgan Rivers'},
}


def text_value(field, schema):
    if schema.get('enum'):
        return schema['enum'][0]
    if schema.get('format') == 'date-time' or re.search(r'(?:_at|_date|_time)$', field):
        return STAMP
    if field in STRINGS:
        return STRINGS[field]
    if field.endswith('_url') or field in ('url', 'html', 'git', 'self', 'link', 'website'):
        return REPOSITORY
    if 'sha' in field or field.endswith('_commit_id'):
        return SHA
    if field.endswith('_base64'):
        return YAML
    return ' '.join(word.capitalize() if index == 0 else word
                    for index, word in enumerate(field.split('_')))


def specimen(schema, field, model=None):
    if '$ref' in schema:
        return {'fixture_model': schema['$ref'].split('/')[-1]}
    if schema.get('type') == 'array':
        return [specimen(schema.get('items', {}), field)]
    if schema.get('properties') or schema.get('type') == 'object':
        values = {key: specimen(value, key) for key, value in schema.get('properties', {}).items()}
        additional = schema.get('additionalProperties')
        if not values and isinstance(additional, dict):
            return {'PHP': specimen(additional, 'bytes')}
        if model == 'ContentsExtResponse':
            values.pop('file_contents', None)
        values.update(OVERRIDES.get(model, {}))
        return values
    if schema.get('type') == 'string':
        return text_value(field, schema)
    if schema.get('type') == 'integer':
        return 2 if field.endswith('_count') or field in ('total', 'count') else max(schema.get('minimum', 0), 17)
    if schema.get('type') == 'number':
        return 1.25
    if schema.get('type') == 'boolean':
        return field not in ('archived', 'disabled', 'empty', 'expired', 'fork', 'is_archived', 'mirror')
    return None


def response_fixture(spec, operation, status):
    response = operation['responses'].get(str(status), {})
    if response.get('$ref') == '#/responses/RegistrationToken':
        return {'token': 'synthetic-runner-registration-token'}
    if '$ref' in response:
        response = spec['responses'][response['$ref'].split('/')[-1]]
    if response.get('schema'):
        return specimen(response['schema'], 'response')
    return None


def generate(spec):
    operations = {
        entry['operationId']: entry
        for routes in spec['paths'].values()
        for entry in routes.values()
        if isinstance(entry, dict) and 'operationId' in entry
    }
    responses = {}
    requests = {}
    for path in sorted(FIXTURES.glob('*/*.json')):
        for operation, fixture in json.loads(path.read_text(encoding='utf-8')).items():
            if operation not in operations:
                continue
            entry = operations[operation]
            if isinstance(fixture[-1], (dict, list)):
                data = response_fixture(spec, entry, fixture[-2])
                if isinstance(data, (dict, list)) and data:
                    responses[operation] = data
                else:
                    raise ValueError(f'{operation} needs a populated JSON response fixture')
            payload = fixture[-3]
            arguments = fixture[1] if path.parent.name == 'RepositoryGit' else fixture[2]
            if isinstance(payload, (dict, list)) and (arguments.count(payload) == 1 or operation == 'repoGetFileContentsPost'):
                body = next((p['schema'] for p in entry.get('parameters', []) if p['in'] == 'body'), None)
                if body:
                    data = specimen(body, 'request')
                    if isinstance(data, (dict, list)) and data:
                        requests[operation] = data

    for operation in ('ActionsListRepositoryWorkflows', 'ActionsListWorkflowRuns', 'GetWorkflowRun', 'listWorkflowRunJobs', 'repoGet', 'repoGetContents'):
        responses[operation] = response_fixture(spec, operations[operation], 200)

    errors = {'APIError': {'fixture_model': 'APIError'}}
    definitions = spec['definitions']
    models = {}
    pending = [*responses.values(), *requests.values(), *errors.values()]
    while pending:
        value = pending.pop()
        if isinstance(value, dict) and 'fixture_model' in value:
            name = value['fixture_model']
            if name not in models:
                models[name] = specimen(definitions[name], name, name)
                pending.append(models[name])
        elif isinstance(value, dict):
            pending.extend(value.values())
        elif isinstance(value, list):
            pending.extend(value)
    if unused := definitions.keys() - models.keys():
        raise ValueError(f'Gitea schemas without fixtures: {", ".join(sorted(unused))}')
    return {'errors': errors, 'models': models, 'requests': requests, 'responses': responses}


if __name__ == '__main__':
    parser = argparse.ArgumentParser(description=__doc__)
    parser.add_argument('swagger', type=Path)
    args = parser.parse_args()
    spec = json.loads(args.swagger.read_text(encoding='utf-8-sig'))
    canonical = json.dumps(spec, sort_keys=True, separators=(',', ':')).encode()
    if hashlib.sha256(canonical).hexdigest() != SWAGGER_SHA256:
        parser.error('expected the pinned Gitea 28.4.0 specification')
    fixtures = generate(spec)
    output = FIXTURES / 'populated-contracts.json'
    output.write_text(json.dumps(fixtures, indent=2, sort_keys=True) + '\n', encoding='utf-8')
    print(f'{len(fixtures["requests"])} populated requests and {len(fixtures["responses"])} responses from {len(fixtures["models"])} shared models')
