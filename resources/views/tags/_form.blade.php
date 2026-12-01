<x-form.input name="name" label="Назва" :value="$tag->name" required />
<x-form.input name="slug" label="Slug" :value="$tag->slug"
              hint="Латиницею. Залиште порожнім — згенерується з назви." />