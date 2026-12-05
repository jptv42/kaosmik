<?php

namespace Tests\Database\Services;

use App\Entities\Mission;
use App\Models\MissionModel;
use App\Services\MissionService;
use CodeIgniter\Test\CIUnitTestCase;
use CodeIgniter\Test\DatabaseTestTrait;
use Tests\Support\Traits\CreatesPlayers;

final class MissionServiceTest extends CIUnitTestCase
{
    use DatabaseTestTrait;
    use CreatesPlayers;

    protected $migrate   = true;
    protected $refresh   = true;
    protected $DBGroup   = 'tests';
    protected $namespace = null;
    protected $seed      = 'Tests\Support\Database\Seeds\KaosmikTestSeeder';

    private MissionService $service;

    protected function setUp(): void
    {
        parent::setUp();

        $this->service = new MissionService();
    }

    public function testStartMissionCreateMissionInTableMissionResolutions(){

        $missionModel = model(MissionModel::class);


        $player = $this->createPlayer('joueur1');

        $hero1 = $this->createHero($player);
        $hero2 = $this->createHero($player);

        $heroesIds = [$hero1->id, $hero2->id];
        $this->service->startMission($player,$missionId, $heroesIds);

        $this->seeInDatabase('mission_resolutions',[
            'player_id'  => $player->id,
            'mission_id' => $missionId,
        ]);
    }
    public function testResolveAtNullOnStartMission(){
        $mission = $this->createMission('Mission test 1');
        $missionModel = model(MissionModel::class);

        $overrides = [];
        $missionId = $missionModel->insert(new Mission(array_merge([
            'title'=>'Test Mission',
            'description'=>'Ceci est une mission test',
            'level_required'=>1,
            'power_required_min'=>1,
            'power_required_max'=>1,
            'stamina_cost_min'=>1,
            'stamina_cost_max'=>1,
            'team_size_max'=>2,
            'credits_reward_min'=>1,
            'credits_reward_max'=>1,
            'energy_reward_min'=>1,
            'energy_reward_max'=>1,
            'experience_reward_min'=>1,
            'experience_reward_max'=>1,
            'duration'=>60
        ], $overrides)));

        $player = $this->createPlayer('joueur1');

        $hero1 = $this->createHero($player);
        $hero2 = $this->createHero($player);

        $heroesIds = [$hero1->id, $hero2->id];
        $this->service->startMission($player,$missionId, $heroesIds);

        $this->seeInDatabase('mission_resolutions',[
            'player_id'  => $player->id,
            'mission_id' => $missionId,
        ]);

        $this->seeInDatabase('mission_resolutions',['resolved_at' => null]);
    }
}
