@if(count($credentials ?? []) > 0)
<section class="admin-card admin-form-card">
    <h2>Temporary login passwords</h2>
    <p>Give each password privately to its member after verifying their identity. Each password expires in 24 hours. Members must replace it at first login. These passwords are shown only in this response. If lost, issue a new password from Members.</p>
    <div class="admin-table-wrap">
    <table class="admin-table"><thead><tr><th>Email</th><th>Temporary password</th></tr></thead><tbody>
    @foreach($credentials as $credential)
        <tr><td>{{ $credential['email'] }}</td><td><code>{{ $credential['password'] }}</code></td></tr>
    @endforeach
    </tbody></table>
    </div>
</section>
@endif
