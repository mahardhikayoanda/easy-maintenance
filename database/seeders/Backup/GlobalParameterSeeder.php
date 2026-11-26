<?php

namespace Database\Seeders\Backup;

use App\Models\GlobalParameter;
use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class GlobalParameterSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $datas = json_decode('[
            {
              "id": 1,
              "uuid": "f79e3d54-21ea-11ed-b4ab-8afe827cb025",
              "name": "Support",
              "code": "support_whatsapp_number",
              "description": "",
              "value": "08123456789",
              "type": "app_configuration_information",
              "editor_type": "1",
              "is_active": 1,
              "version": 0,
              "created_by": null,
              "updated_by": null,
              "deleted_by": null,
              "created_at": null,
              "updated_at": null,
              "deleted_at": null
            },
            {
              "id": 2,
              "uuid": "f79e3f0c-21ea-11ed-948b-8afe827cb025",
              "name": "Term & Condition",
              "code": "term_and_condition",
              "description": "",
              "value": "<h1>Lorem ipsum dolor sit amet consectetuer adipiscing\n                elit</h1>\n                <p>Lorem ipsum dolor sit amet, consectetuer adipiscing\n                elit. Aenean commodo ligula eget dolor. Aenean massa\n                <strong>strong</strong>. Cum sociis natoque penatibus\n                et magnis dis parturient montes, nascetur ridiculus\n                mus. Donec quam felis, ultricies nec, pellentesque\n                eu, pretium quis, sem. Nulla consequat massa quis\n                enim. Donec pede justo, fringilla vel, aliquet nec,\n                vulputate eget, arcu. In enim justo, rhoncus ut,\n                imperdiet a, venenatis vitae, justo. Nullam dictum\n                felis eu pede <a class=\"external ext\" href=\"#\">link</a>\n                mollis pretium. Integer tincidunt. Cras dapibus.\n                Vivamus elementum semper nisi. Aenean vulputate\n                eleifend tellus. Aenean leo ligula, porttitor eu,\n                consequat vitae, eleifend ac, enim. Aliquam lorem ante,\n                dapibus in, viverra quis, feugiat a, tellus. Phasellus\n                viverra nulla ut metus varius laoreet. Quisque rutrum.\n                Aenean imperdiet. Etiam ultricies nisi vel augue.\n                Curabitur ullamcorper ultricies nisi.</p>\n                <h1>Lorem ipsum dolor sit amet consectetuer adipiscing\n                elit</h1>\n                <h2>Aenean commodo ligula eget dolor aenean massa</h2>\n                <p>Lorem ipsum dolor sit amet, consectetuer adipiscing\n                elit. Aenean commodo ligula eget dolor. Aenean massa.\n                Cum sociis natoque penatibus et magnis dis parturient\n                montes, nascetur ridiculus mus. Donec quam felis,\n                ultricies nec, pellentesque eu, pretium quis, sem.</p>\n                <h2>Aenean commodo ligula eget dolor aenean massa</h2>\n                <p>Lorem ipsum dolor sit amet, consectetuer adipiscing\n                elit. Aenean commodo ligula eget dolor. Aenean massa.\n                Cum sociis natoque penatibus et magnis dis parturient\n                montes, nascetur ridiculus mus. Donec quam felis,\n                ultricies nec, pellentesque eu, pretium quis, sem.</p>\n                <ul>\n                  <li>Lorem ipsum dolor sit amet consectetuer.</li>\n                  <li>Aenean commodo ligula eget dolor.</li>\n                  <li>Aenean massa cum sociis natoque penatibus.</li>\n                </ul>\n                <p>Lorem ipsum dolor sit amet, consectetuer adipiscing\n                elit. Aenean commodo ligula eget dolor. Aenean massa.\n                Cum sociis natoque penatibus et magnis dis parturient\n                montes, nascetur ridiculus mus. Donec quam felis,\n                ultricies nec, pellentesque eu, pretium quis, sem.</p>\n                <form action=\"#\" method=\"post\">\n                  <fieldset>\n                    <label for=\"name\">Name:</label>\n                    <input type=\"text\" id=\"name\" placeholder=\"Enter your\n                full name\" />\n\n                    <label for=\"email\">Email:</label>\n                    <input type=\"email\" id=\"email\" placeholder=\"Enter\n                your email address\" />\n\n                    <label for=\"message\">Message:</label>\n                    <textarea id=\"message\" placeholder=\"Whats on your\n                mind?\"></textarea>\n\n                    <input type=\"submit\" value=\"Send message\" />\n\n                  </fieldset>\n                </form>\n                <p>Lorem ipsum dolor sit amet, consectetuer adipiscing\n                elit. Aenean commodo ligula eget dolor. Aenean massa.\n                Cum sociis natoque penatibus et magnis dis parturient\n                montes, nascetur ridiculus mus. Donec quam felis,\n                ultricies nec, pellentesque eu, pretium quis, sem.</p>\n                <table class=\"data\">\n                  <tr>\n                    <th>Entry Header 1</th>\n                    <th>Entry Header 2</th>\n                    <th>Entry Header 3</th>\n                    <th>Entry Header 4</th>\n                  </tr>\n                  <tr>\n                    <td>Entry First Line 1</td>\n                    <td>Entry First Line 2</td>\n                    <td>Entry First Line 3</td>\n                    <td>Entry First Line 4</td>\n                  </tr>\n                  <tr>\n                    <td>Entry Line 1</td>\n                    <td>Entry Line 2</td>\n                    <td>Entry Line 3</td>\n                    <td>Entry Line 4</td>\n                  </tr>\n                  <tr>\n                    <td>Entry Last Line 1</td>\n                    <td>Entry Last Line 2</td>\n                    <td>Entry Last Line 3</td>\n                    <td>Entry Last Line 4</td>\n                  </tr>\n                </table>\n                <p>Lorem ipsum dolor sit amet, consectetuer adipiscing\n                elit. Aenean commodo ligula eget dolor. Aenean massa.\n                Cum sociis natoque penatibus et magnis dis parturient\n                montes, nascetur ridiculus mus. Donec quam felis,\n                ultricies nec, pellentesque eu, pretium quis, sem.</p>",
              "type": "app_configuration_information",
              "editor_type": "2",
              "is_active": 1,
              "version": 0,
              "created_by": null,
              "updated_by": null,
              "deleted_by": null,
              "created_at": null,
              "updated_at": null,
              "deleted_at": null
            },
            {
              "id": 3,
              "uuid": "f79e3fca-21ea-11ed-b089-8afe827cb025",
              "name": "Privacy Policy",
              "code": "privacy_policy",
              "description": "",
              "value": "<h1>Lorem ipsum dolor sit amet consectetuer adipiscing\n                elit</h1>\n                <p>Lorem ipsum dolor sit amet, consectetuer adipiscing\n                elit. Aenean commodo ligula eget dolor. Aenean massa\n                <strong>strong</strong>. Cum sociis natoque penatibus\n                et magnis dis parturient montes, nascetur ridiculus\n                mus. Donec quam felis, ultricies nec, pellentesque\n                eu, pretium quis, sem. Nulla consequat massa quis\n                enim. Donec pede justo, fringilla vel, aliquet nec,\n                vulputate eget, arcu. In enim justo, rhoncus ut,\n                imperdiet a, venenatis vitae, justo. Nullam dictum\n                felis eu pede <a class=\"external ext\" href=\"#\">link</a>\n                mollis pretium. Integer tincidunt. Cras dapibus.\n                Vivamus elementum semper nisi. Aenean vulputate\n                eleifend tellus. Aenean leo ligula, porttitor eu,\n                consequat vitae, eleifend ac, enim. Aliquam lorem ante,\n                dapibus in, viverra quis, feugiat a, tellus. Phasellus\n                viverra nulla ut metus varius laoreet. Quisque rutrum.\n                Aenean imperdiet. Etiam ultricies nisi vel augue.\n                Curabitur ullamcorper ultricies nisi.</p>\n                <h1>Lorem ipsum dolor sit amet consectetuer adipiscing\n                elit</h1>\n                <h2>Aenean commodo ligula eget dolor aenean massa</h2>\n                <p>Lorem ipsum dolor sit amet, consectetuer adipiscing\n                elit. Aenean commodo ligula eget dolor. Aenean massa.\n                Cum sociis natoque penatibus et magnis dis parturient\n                montes, nascetur ridiculus mus. Donec quam felis,\n                ultricies nec, pellentesque eu, pretium quis, sem.</p>\n                <h2>Aenean commodo ligula eget dolor aenean massa</h2>\n                <p>Lorem ipsum dolor sit amet, consectetuer adipiscing\n                elit. Aenean commodo ligula eget dolor. Aenean massa.\n                Cum sociis natoque penatibus et magnis dis parturient\n                montes, nascetur ridiculus mus. Donec quam felis,\n                ultricies nec, pellentesque eu, pretium quis, sem.</p>\n                <ul>\n                  <li>Lorem ipsum dolor sit amet consectetuer.</li>\n                  <li>Aenean commodo ligula eget dolor.</li>\n                  <li>Aenean massa cum sociis natoque penatibus.</li>\n                </ul>\n                <p>Lorem ipsum dolor sit amet, consectetuer adipiscing\n                elit. Aenean commodo ligula eget dolor. Aenean massa.\n                Cum sociis natoque penatibus et magnis dis parturient\n                montes, nascetur ridiculus mus. Donec quam felis,\n                ultricies nec, pellentesque eu, pretium quis, sem.</p>\n                <form action=\"#\" method=\"post\">\n                  <fieldset>\n                    <label for=\"name\">Name:</label>\n                    <input type=\"text\" id=\"name\" placeholder=\"Enter your\n                full name\" />\n\n                    <label for=\"email\">Email:</label>\n                    <input type=\"email\" id=\"email\" placeholder=\"Enter\n                your email address\" />\n\n                    <label for=\"message\">Message:</label>\n                    <textarea id=\"message\" placeholder=\"Whats on your\n                mind?\"></textarea>\n\n                    <input type=\"submit\" value=\"Send message\" />\n\n                  </fieldset>\n                </form>\n                <p>Lorem ipsum dolor sit amet, consectetuer adipiscing\n                elit. Aenean commodo ligula eget dolor. Aenean massa.\n                Cum sociis natoque penatibus et magnis dis parturient\n                montes, nascetur ridiculus mus. Donec quam felis,\n                ultricies nec, pellentesque eu, pretium quis, sem.</p>\n                <table class=\"data\">\n                  <tr>\n                    <th>Entry Header 1</th>\n                    <th>Entry Header 2</th>\n                    <th>Entry Header 3</th>\n                    <th>Entry Header 4</th>\n                  </tr>\n                  <tr>\n                    <td>Entry First Line 1</td>\n                    <td>Entry First Line 2</td>\n                    <td>Entry First Line 3</td>\n                    <td>Entry First Line 4</td>\n                  </tr>\n                  <tr>\n                    <td>Entry Line 1</td>\n                    <td>Entry Line 2</td>\n                    <td>Entry Line 3</td>\n                    <td>Entry Line 4</td>\n                  </tr>\n                  <tr>\n                    <td>Entry Last Line 1</td>\n                    <td>Entry Last Line 2</td>\n                    <td>Entry Last Line 3</td>\n                    <td>Entry Last Line 4</td>\n                  </tr>\n                </table>\n                <p>Lorem ipsum dolor sit amet, consectetuer adipiscing\n                elit. Aenean commodo ligula eget dolor. Aenean massa.\n                Cum sociis natoque penatibus et magnis dis parturient\n                montes, nascetur ridiculus mus. Donec quam felis,\n                ultricies nec, pellentesque eu, pretium quis, sem.</p>",
              "type": "app_configuration_information",
              "editor_type": "2",
              "is_active": 1,
              "version": 0,
              "created_by": null,
              "updated_by": null,
              "deleted_by": null,
              "created_at": null,
              "updated_at": null,
              "deleted_at": null
            }
          ]',true);
          foreach ($datas as $data) {
            $data['created_at'] = ($data['created_at']!=null) ? Carbon::parse($data['created_at'])->subHours(7)->timestamp : null;
            $data['updated_at'] = ($data['updated_at']!=null) ? Carbon::parse($data['updated_at'])->subHours(7)->timestamp : null;
            $data['deleted_at'] = ($data['deleted_at']!=null) ? Carbon::parse($data['deleted_at'])->subHours(7)->timestamp : null;
            GlobalParameter::create($data);
          }
          DB::select("SELECT setval('global_parameters_id_seq', 3, true)");
    }
}
